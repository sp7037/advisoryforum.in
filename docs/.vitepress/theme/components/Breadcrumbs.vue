<script setup lang="ts">
defineProps<{
  items: { label: string; href: string }[]
}>()
</script>

<template>
  <nav class="af-breadcrumbs" aria-label="Breadcrumb">
    <ol>
      <li v-for="(item, index) in items" :key="item.href + index">
        <a v-if="index < items.length - 1" :href="item.href">{{ item.label }}</a>
        <span v-else aria-current="page">{{ item.label }}</span>
      </li>
    </ol>
  </nav>
</template>
