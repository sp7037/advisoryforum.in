<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue'

const regulators = [
  'Indian Nursing Council (INC)',
  'National Medical Commission (NMC)',
  'Pharmacy Council of India (PCI)',
  'Bar Council of India (BCI)',
  'AICTE',
  'NCTE',
  'CBSE',
  'NCISM',
  'NCH',
  'State Government / Department',
  'State Council',
  'University / Affiliating Body',
  'Other'
]

const natures = [
  'Building / Campus',
  'Land / Ownership / Possession',
  'Faculty / Staffing',
  'Hospital / Clinical Facility',
  'Laboratory / Infrastructure',
  'Inspection / Verification',
  'Affiliation / Recognition',
  'Documentation / Certificate',
  'Student Welfare / Safety',
  'Governance / Institutional Integrity',
  'Other'
]

const evidenceOptions = [
  'Official document',
  'Photograph',
  'Video',
  'Geo-location information',
  'Official correspondence',
  'Registration record',
  'Public record',
  'Other',
  'No supporting material presently'
]

const form = reactive({
  name: '',
  email: '',
  mobile: '',
  institution_name: '',
  institution_type: '',
  state: '',
  district: '',
  regulatory_authority: '',
  programme: '',
  nature_of_concern: '',
  concern_details: '',
  relevant_dates: '',
  already_contacted: '',
  authority_contacted: '',
  complaint_reference: '',
  communication_date: '',
  evidence: [] as string[],
  identity_handling: '',
  confirm_accuracy: false,
  confirm_lawful: false,
  confirm_no_guarantee: false,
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
  return `${base}/api/concern.php`
})

function validateClient(): boolean {
  Object.keys(fieldErrors).forEach((k) => delete fieldErrors[k])
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) fieldErrors.email = 'Please enter a valid email address.'
  if (form.institution_name.trim().length < 2) fieldErrors.institution_name = 'Institution name is required.'
  if (form.state.trim().length < 2) fieldErrors.state = 'State is required.'
  if (!form.regulatory_authority) fieldErrors.regulatory_authority = 'Please select a regulatory authority.'
  if (!form.nature_of_concern) fieldErrors.nature_of_concern = 'Please select the nature of concern.'
  if (form.concern_details.trim().length < 20) fieldErrors.concern_details = 'Please provide sufficient concern details.'
  if (!form.already_contacted) fieldErrors.already_contacted = 'Please indicate whether you have already contacted an authority.'
  if (form.already_contacted === 'Yes' && form.authority_contacted.trim() === '') {
    fieldErrors.authority_contacted = 'Please name the authority contacted.'
  }
  if (!form.identity_handling) fieldErrors.identity_handling = 'Please select an identity-handling preference.'
  if (!form.confirm_accuracy) fieldErrors.confirm_accuracy = 'Required confirmation.'
  if (!form.confirm_lawful) fieldErrors.confirm_lawful = 'Required confirmation.'
  if (!form.confirm_no_guarantee) fieldErrors.confirm_no_guarantee = 'Required confirmation.'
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
    const res = await fetch(apiUrl.value, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify(form)
    })
    const data = await res.json().catch(() => ({}))
    if (!res.ok || !data.ok) {
      errorMsg.value = data.message || 'Unable to submit your information. Please try again later.'
      return
    }
    successMsg.value = data.message
    reference.value = data.reference || ''
    form.name = ''
    form.email = ''
    form.mobile = ''
    form.institution_name = ''
    form.institution_type = ''
    form.state = ''
    form.district = ''
    form.regulatory_authority = ''
    form.programme = ''
    form.nature_of_concern = ''
    form.concern_details = ''
    form.relevant_dates = ''
    form.already_contacted = ''
    form.authority_contacted = ''
    form.complaint_reference = ''
    form.communication_date = ''
    form.evidence = []
    form.identity_handling = ''
    form.confirm_accuracy = false
    form.confirm_lawful = false
    form.confirm_no_guarantee = false
    form.form_started_at = Math.floor(Date.now() / 1000)
  } catch {
    errorMsg.value = 'Unable to reach the server. Please try again later or email secretary@advisoryforum.in.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <form class="af-form" novalidate @submit.prevent="onSubmit">
    <div class="af-hp" aria-hidden="true">
      <label>Website<input v-model="form.website" type="text" tabindex="-1" autocomplete="off" /></label>
    </div>

    <fieldset class="af-fieldset">
      <legend>Your details</legend>
      <div class="af-form-grid">
        <div class="af-field">
          <label for="c-name">Your Name</label>
          <input id="c-name" v-model="form.name" type="text" maxlength="120" autocomplete="name" />
        </div>
        <div class="af-field">
          <label for="c-email">Email Address <span aria-hidden="true">*</span></label>
          <input id="c-email" v-model="form.email" type="email" required maxlength="200" autocomplete="email" :aria-invalid="!!fieldErrors.email" />
          <p v-if="fieldErrors.email" class="af-field-error" role="alert">{{ fieldErrors.email }}</p>
        </div>
        <div class="af-field">
          <label for="c-mobile">Mobile Number</label>
          <input id="c-mobile" v-model="form.mobile" type="tel" maxlength="30" autocomplete="tel" />
        </div>
      </div>
    </fieldset>

    <fieldset class="af-fieldset">
      <legend>Institution</legend>
      <div class="af-form-grid">
        <div class="af-field">
          <label for="c-inst">Institution Name <span aria-hidden="true">*</span></label>
          <input id="c-inst" v-model="form.institution_name" type="text" required maxlength="200" :aria-invalid="!!fieldErrors.institution_name" />
          <p v-if="fieldErrors.institution_name" class="af-field-error" role="alert">{{ fieldErrors.institution_name }}</p>
        </div>
        <div class="af-field">
          <label for="c-itype">Institution Type</label>
          <input id="c-itype" v-model="form.institution_type" type="text" maxlength="120" />
        </div>
        <div class="af-field">
          <label for="c-state">State <span aria-hidden="true">*</span></label>
          <input id="c-state" v-model="form.state" type="text" required maxlength="100" :aria-invalid="!!fieldErrors.state" />
          <p v-if="fieldErrors.state" class="af-field-error" role="alert">{{ fieldErrors.state }}</p>
        </div>
        <div class="af-field">
          <label for="c-district">District</label>
          <input id="c-district" v-model="form.district" type="text" maxlength="100" />
        </div>
        <div class="af-field">
          <label for="c-reg">Regulatory Authority <span aria-hidden="true">*</span></label>
          <select id="c-reg" v-model="form.regulatory_authority" required>
            <option disabled value="">Select authority</option>
            <option v-for="r in regulators" :key="r" :value="r">{{ r }}</option>
          </select>
          <p v-if="fieldErrors.regulatory_authority" class="af-field-error" role="alert">{{ fieldErrors.regulatory_authority }}</p>
        </div>
        <div class="af-field">
          <label for="c-prog">Programme / Course</label>
          <input id="c-prog" v-model="form.programme" type="text" maxlength="200" />
        </div>
      </div>
    </fieldset>

    <fieldset class="af-fieldset">
      <legend>Concern</legend>
      <div class="af-field">
        <label for="c-nature">Nature of Concern <span aria-hidden="true">*</span></label>
        <select id="c-nature" v-model="form.nature_of_concern" required>
          <option disabled value="">Select nature of concern</option>
          <option v-for="n in natures" :key="n" :value="n">{{ n }}</option>
        </select>
        <p v-if="fieldErrors.nature_of_concern" class="af-field-error" role="alert">{{ fieldErrors.nature_of_concern }}</p>
      </div>
      <div class="af-field">
        <label for="c-details">Concern Details <span aria-hidden="true">*</span></label>
        <textarea id="c-details" v-model="form.concern_details" rows="7" required maxlength="8000" />
        <p v-if="fieldErrors.concern_details" class="af-field-error" role="alert">{{ fieldErrors.concern_details }}</p>
      </div>
      <div class="af-field">
        <label for="c-dates">Relevant Dates</label>
        <input id="c-dates" v-model="form.relevant_dates" type="text" maxlength="500" />
      </div>
    </fieldset>

    <fieldset class="af-fieldset">
      <legend>Prior communication</legend>
      <div class="af-field">
        <span class="af-label-text">Have you already contacted an authority? <span aria-hidden="true">*</span></span>
        <div class="af-radio-row">
          <label><input v-model="form.already_contacted" type="radio" value="Yes" name="already_contacted" /> Yes</label>
          <label><input v-model="form.already_contacted" type="radio" value="No" name="already_contacted" /> No</label>
        </div>
        <p v-if="fieldErrors.already_contacted" class="af-field-error" role="alert">{{ fieldErrors.already_contacted }}</p>
      </div>
      <div v-if="form.already_contacted === 'Yes'" class="af-form-grid">
        <div class="af-field">
          <label for="c-auth">Authority Contacted</label>
          <input id="c-auth" v-model="form.authority_contacted" type="text" maxlength="200" />
          <p v-if="fieldErrors.authority_contacted" class="af-field-error" role="alert">{{ fieldErrors.authority_contacted }}</p>
        </div>
        <div class="af-field">
          <label for="c-ref">Reference / Complaint Number</label>
          <input id="c-ref" v-model="form.complaint_reference" type="text" maxlength="120" />
        </div>
        <div class="af-field">
          <label for="c-cdate">Date of Communication</label>
          <input id="c-cdate" v-model="form.communication_date" type="text" maxlength="80" />
        </div>
      </div>
    </fieldset>

    <fieldset class="af-fieldset">
      <legend>Evidence available</legend>
      <p class="af-form-note">Select all that apply. Document upload is not enabled on this form.</p>
      <div class="af-check-list">
        <label v-for="opt in evidenceOptions" :key="opt" class="af-check">
          <input v-model="form.evidence" type="checkbox" :value="opt" />
          <span>{{ opt }}</span>
        </label>
      </div>
      <p class="af-form-note">
        For security and privacy reasons, document upload is not enabled on this form at present.
        If supporting material is required, the Forum may request it by email.
      </p>
    </fieldset>

    <fieldset class="af-fieldset">
      <legend>Identity handling</legend>
      <div class="af-radio-col">
        <label>
          <input v-model="form.identity_handling" type="radio" name="identity_handling" value="I am comfortable being contacted normally" />
          I am comfortable being contacted normally
        </label>
        <label>
          <input v-model="form.identity_handling" type="radio" name="identity_handling" value="Please handle my identity sensitively" />
          Please handle my identity sensitively
        </label>
      </div>
      <p v-if="fieldErrors.identity_handling" class="af-field-error" role="alert">{{ fieldErrors.identity_handling }}</p>
      <p class="af-form-note">
        The Forum will seek to handle sensitive information responsibly, but absolute confidentiality cannot be guaranteed
        where disclosure is required by law or necessary in formal proceedings.
      </p>
    </fieldset>

    <fieldset class="af-fieldset">
      <legend>Confirmations</legend>
      <label class="af-check">
        <input v-model="form.confirm_accuracy" type="checkbox" />
        <span>I believe the information submitted is accurate to the best of my knowledge.</span>
      </label>
      <label class="af-check">
        <input v-model="form.confirm_lawful" type="checkbox" />
        <span>I have not obtained the submitted information through hacking, trespass, impersonation or another unlawful method.</span>
      </label>
      <label class="af-check">
        <input v-model="form.confirm_no_guarantee" type="checkbox" />
        <span>I understand that submission does not guarantee investigation, regulatory action or publication.</span>
      </label>
      <p v-if="fieldErrors.confirm_accuracy || fieldErrors.confirm_lawful || fieldErrors.confirm_no_guarantee" class="af-field-error" role="alert">
        All confirmations are required.
      </p>
    </fieldset>

    <p class="af-form-note">
      Submission does not create an advocate–client relationship, does not establish a statutory complaint proceeding,
      and does not mean allegations have been verified.
    </p>

    <button class="af-btn af-btn-primary" type="submit" :disabled="submitting">
      {{ submitting ? 'Submitting…' : 'Submit Concern' }}
    </button>

    <div v-if="errorMsg" class="af-form-status af-form-status-error" role="alert">{{ errorMsg }}</div>
    <div v-if="successMsg" class="af-form-status af-form-status-ok" role="status">
      <p>{{ successMsg }}</p>
      <p v-if="reference"><strong>Reference:</strong> {{ reference }}</p>
    </div>
  </form>
</template>
