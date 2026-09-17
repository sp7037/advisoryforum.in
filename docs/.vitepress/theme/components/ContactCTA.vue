<script setup lang="ts">
withDefaults(
  defineProps<{
    heading?: string
    email?: string
  }>(),
  {
    heading: 'Institutional Compliance & Public Interest Desk',
    email: 'secretary@advisoryforum.in'
  }
)
</script>

<template>
  <aside class="af-panel" aria-label="Contact">
    <h3>{{ heading }}</h3>
    <p style="margin: 0 0 0.35rem; color: var(--text); font-size: 0.95rem; line-height: 1.5; font-weight: 600;">
      Indian Advisory Forum for Legal &amp; Institutional Compliance
    </p>
    <p style="margin: 0 0 0.75rem; color: var(--muted); font-size: 0.92rem; line-height: 1.55;">
      For general correspondence and structured public-interest submissions:
    </p>
    <p style="margin: 0;">
      <a class="af-btn af-btn-primary" :href="`mailto:${email}`">{{ email }}</a>
    </p>
  </aside>
</template>
