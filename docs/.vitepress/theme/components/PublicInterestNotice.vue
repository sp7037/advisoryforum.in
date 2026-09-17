<script setup lang="ts">
withDefaults(
  defineProps<{
    title?: string
  }>(),
  {
    title: 'Public-interest guidance'
  }
)
</script>

<template>
  <aside class="af-panel" role="note" aria-label="Public interest notice">
    <span class="af-label af-label-guidance">Public-Interest Guidance</span>
    <h3>{{ title }}</h3>
    <div style="color: var(--muted); font-size: 0.95rem; line-height: 1.6;">
      <slot>
        <p style="margin: 0;">
          Serious institutional compliance concerns should be specific, evidence-based, capable of
          verification and submitted responsibly. Do not submit information obtained unlawfully.
        </p>
      </slot>
    </div>
  </aside>
</template>
