<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'
import { submitFormJson } from '../lib/formSubmit'

const enquiryTypes = [
  'General Enquiry',
  'Institutional Compliance',
  'Regulatory Information',
  'Institutional Support',
  'Public Interest',
  'Website / Correction',
  'Media / Research',
  'Other'
]

const form = reactive({
  full_name: '',
  email: '',
  mobile: '',
  organisation: '',
  state: '',
  enquiry_type: '',
  message: '',
  confirm_accuracy: false,
  website: '',
  form_started_at: 0
})

const submitting = ref(false)
const errorMsg = ref('')
const successMsg = ref('')
const reference = ref('')
const fieldErrors = reactive<Record<string, string>>({})

onMounted(() => {
  form.form_started_at = Math.floor(Date.now() / 1000)
})

const apiUrl = computed(() => {
  const base = (import.meta as any).env?.VITE_API_BASE || ''
  return `${base}/api/contact.php`
})

function validateClient(): boolean {
  Object.keys(fieldErrors).forEach((k) => delete fieldErrors[k])
  if (form.full_name.trim().length < 2) fieldErrors.full_name = 'Please enter your full name.'
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) fieldErrors.email = 'Please enter a valid email address.'
  if (!form.enquiry_type) fieldErrors.enquiry_type = 'Please select an enquiry type.'
  if (form.message.trim().length < 10) fieldErrors.message = 'Please enter a message (at least 10 characters).'
  if (!form.confirm_accuracy) fieldErrors.confirm_accuracy = 'Please confirm the declaration.'
  return Object.keys(fieldErrors).length === 0
}

async function onSubmit() {
  errorMsg.value = ''
  successMsg.value = ''
  reference.value = ''
  if (!validateClient()) {
    errorMsg.value = 'Please correct the highlighted fields.'
    return
  }
  submitting.value = true
  try {
    const result = await submitFormJson(
      apiUrl.value,
      { ...form },
      'Unable to send your message. Please try again later.'
    )
    if (!result.ok) {
      errorMsg.value = result.message
      return
    }
    successMsg.value = result.message
    reference.value = result.data.reference || ''
    form.full_name = ''
    form.email = ''
    form.mobile = ''
    form.organisation = ''
    form.state = ''
    form.enquiry_type = ''
    form.message = ''
    form.confirm_accuracy = false
    form.website = ''
    form.form_started_at = Math.floor(Date.now() / 1000)
  } catch {
    errorMsg.value = 'Unable to reach the server. Please try again later or email secretary@advisoryforum.in.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <form class="af-form" novalidate @submit.prevent="onSubmit" aria-describedby="contact-privacy">
    <div class="af-hp" aria-hidden="true">
      <label>Website<input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" /></label>
    </div>

    <div class="af-form-grid">
      <div class="af-field">
        <label for="contact-name">Full Name <span aria-hidden="true">*</span></label>
        <input id="contact-name" v-model="form.full_name" type="text" name="full_name" required maxlength="120" autocomplete="name" :aria-invalid="!!fieldErrors.full_name" aria-describedby="err-contact-name" />
        <p v-if="fieldErrors.full_name" id="err-contact-name" class="af-field-error" role="alert">{{ fieldErrors.full_name }}</p>
      </div>

      <div class="af-field">
        <label for="contact-email">Email Address <span aria-hidden="true">*</span></label>
        <input id="contact-email" v-model="form.email" type="email" name="email" required maxlength="200" autocomplete="email" :aria-invalid="!!fieldErrors.email" aria-describedby="err-contact-email" />
        <p v-if="fieldErrors.email" id="err-contact-email" class="af-field-error" role="alert">{{ fieldErrors.email }}</p>
      </div>

      <div class="af-field">
        <label for="contact-mobile">Mobile Number</label>
        <input id="contact-mobile" v-model="form.mobile" type="tel" name="mobile" maxlength="30" autocomplete="tel" />
      </div>

      <div class="af-field">
        <label for="contact-org">Organisation / Institution</label>
        <input id="contact-org" v-model="form.organisation" type="text" name="organisation" maxlength="200" autocomplete="organization" />
      </div>

      <div class="af-field">
        <label for="contact-state">State</label>
        <input id="contact-state" v-model="form.state" type="text" name="state" maxlength="100" placeholder="Enter State / Union Territory" autocomplete="address-level1" />
      </div>

      <div class="af-field">
        <label for="contact-type">Subject / Enquiry Type <span aria-hidden="true">*</span></label>
        <select id="contact-type" v-model="form.enquiry_type" name="enquiry_type" required :aria-invalid="!!fieldErrors.enquiry_type" aria-describedby="err-contact-type">
          <option disabled value="">Select enquiry type</option>
          <option v-for="t in enquiryTypes" :key="t" :value="t">{{ t }}</option>
        </select>
        <p v-if="fieldErrors.enquiry_type" id="err-contact-type" class="af-field-error" role="alert">{{ fieldErrors.enquiry_type }}</p>
      </div>
    </div>

    <div class="af-field">
      <label for="contact-message">Message <span aria-hidden="true">*</span></label>
      <textarea id="contact-message" v-model="form.message" name="message" rows="6" required maxlength="5000" :aria-invalid="!!fieldErrors.message" aria-describedby="err-contact-message" />
      <p v-if="fieldErrors.message" id="err-contact-message" class="af-field-error" role="alert">{{ fieldErrors.message }}</p>
    </div>

    <div class="af-check">
      <input id="contact-confirm" v-model="form.confirm_accuracy" type="checkbox" name="confirm_accuracy" />
      <label for="contact-confirm">
        I confirm that the information submitted is accurate to the best of my knowledge and is being submitted for a legitimate purpose.
      </label>
    </div>
    <p v-if="fieldErrors.confirm_accuracy" class="af-field-error" role="alert">{{ fieldErrors.confirm_accuracy }}</p>

    <p id="contact-privacy" class="af-form-note">
      Information submitted through this form will be used only for responding to your enquiry and related administrative purposes.
      Submitting this form does not create an advocate–client relationship or guarantee a particular outcome.
    </p>

    <button class="af-btn af-btn-primary" type="submit" :disabled="submitting">
      {{ submitting ? 'Sending…' : 'Send Message' }}
    </button>

    <div v-if="errorMsg" class="af-form-status af-form-status-error" role="alert">{{ errorMsg }}</div>
    <div v-if="successMsg" class="af-form-status af-form-status-ok" role="status">
      <p>{{ successMsg }}</p>
      <p v-if="reference"><strong>Reference:</strong> {{ reference }}</p>
    </div>
  </form>
</template>
