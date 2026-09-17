<script setup lang="ts">
import DefaultTheme from 'vitepress/theme'
import { useData, useRoute } from 'vitepress'
import { watchEffect } from 'vue'
import SiteFooter from './components/SiteFooter.vue'

const { page } = useData()
const route = useRoute()

watchEffect(() => {
  if (typeof document === 'undefined') return
  const home = page.value.relativePath === 'index.md'
  document.documentElement.classList.toggle('home-page', home)
})
</script>

<template>
  <a href="#VPContent" class="skip-link">Skip to content</a>
  <DefaultTheme.Layout>
    <template #layout-bottom>
      <SiteFooter />
    </template>
  </DefaultTheme.Layout>
</template>
