<script setup lang="ts">
defineProps<{
  authority?: string
  document?: string
  date?: string
  sourceUrl?: string
  lastReviewed?: string
}>()
</script>

<template>
  <aside class="af-panel af-panel-official" aria-label="Official source">
    <span class="af-label af-label-official">Official Source</span>
    <h3>Source panel</h3>
    <dl>
      <template v-if="authority">
        <dt>Authority</dt>
        <dd>{{ authority }}</dd>
      </template>
      <template v-if="document">
        <dt>Document</dt>
        <dd>{{ document }}</dd>
      </template>
      <template v-if="date">
        <dt>Date</dt>
        <dd>{{ date }}</dd>
      </template>
      <template v-if="sourceUrl">
        <dt>Source URL</dt>
        <dd>
          <a :href="sourceUrl" target="_blank" rel="noopener noreferrer">{{ sourceUrl }}</a>
        </dd>
      </template>
      <template v-if="lastReviewed">
        <dt>Last reviewed by Forum</dt>
        <dd>{{ lastReviewed }}</dd>
      </template>
    </dl>
    <p v-if="!authority && !document && !sourceUrl" style="margin: 0; color: var(--muted); font-size: 0.9rem;">
      Cite the primary official document, date and URL whenever publishing regulatory updates.
    </p>
  </aside>
</template>
