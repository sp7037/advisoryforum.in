<script setup lang="ts">
defineProps<{
  title: string
  description: string
  href: string
}>()
</script>

<template>
  <article class="af-card">
    <a :href="href">
      <h3>{{ title }}</h3>
      <p>{{ description }}</p>
    </a>
  </article>
</template>
