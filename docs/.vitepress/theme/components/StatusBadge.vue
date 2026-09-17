<script setup lang="ts">
const props = defineProps<{
  type: 'official' | 'explanation' | 'note' | 'verify' | 'guidance'
  label?: string
}>()

const labels: Record<string, string> = {
  official: 'Official Source',
  explanation: 'Forum Explanation',
  note: 'Compliance Note',
  verify: 'Verify Current Requirement',
  guidance: 'Public-Interest Guidance'
}

const classMap: Record<string, string> = {
  official: 'af-label-official',
  explanation: 'af-label-explanation',
  note: 'af-label-note',
  verify: 'af-label-verify',
  guidance: 'af-label-guidance'
}
</script>

<template>
  <span class="af-label" :class="classMap[props.type]" role="status">
    {{ label || labels[props.type] }}
  </span>
</template>
