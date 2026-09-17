<script setup lang="ts">
withDefaults(
  defineProps<{
    title?: string
  }>(),
  {
    title: 'Important disclaimer'
  }
)
</script>

<template>
  <aside class="af-panel af-panel-disclaimer" role="note">
    <span class="af-label af-label-note">Compliance Note</span>
    <h3>{{ title }}</h3>
    <div class="af-disclaimer-body">
      <slot>
        <p style="margin: 0; color: var(--muted); font-size: 0.95rem; line-height: 1.6;">
          The Indian Advisory Forum for Legal &amp; Institutional Compliance is an independent
          voluntary public-interest initiative. It is not a government department, statutory
          regulator, court or law firm. Regulatory requirements and decisions remain subject to
          the competent authorities and applicable law. Official sources prevail over Forum summaries.
        </p>
      </slot>
    </div>
  </aside>
</template>
