<script setup lang="ts">
defineProps<{
  title: string
  description: string
  href: string
  meta?: string
}>()
</script>

<template>
  <article class="af-card">
    <a :href="href">
      <h3>{{ title }}</h3>
      <p>{{ description }}</p>
      <span v-if="meta" class="af-meta">{{ meta }}</span>
    </a>
  </article>
</template>
