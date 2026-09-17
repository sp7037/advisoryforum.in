<script setup lang="ts">
import { siteConfig } from '../../data/regulators'

const year = new Date().getFullYear()
const tagline = 'Independent Institutional Review • Regulatory Compliance • Public Interest'
</script>

<template>
  <footer class="af-footer-extra" role="contentinfo">
    <div class="af-footer-inner">
      <div>
        <p class="af-footer-brand">
          Indian Advisory Forum for Legal &amp; Institutional Compliance
        </p>
        <p class="af-footer-tagline">{{ tagline }}</p>
        <p class="af-footer-contact">
          <a :href="`mailto:${siteConfig.email}`">{{ siteConfig.email }}</a><br />
          <a href="https://advisoryforum.in">advisoryforum.in</a>
        </p>
      </div>
      <div>
        <h3>Quick links</h3>
        <ul>
          <li><a href="/regulators/">Regulatory Areas</a></li>
          <li><a href="/compliance/">Compliance Guides</a></li>
          <li><a href="/public-interest/">Public Interest</a></li>
          <li><a href="/contact/">Contact</a></li>
        </ul>
      </div>
      <div>
        <h3>Legal</h3>
        <ul>
          <li><a href="/legal/disclaimer/">Legal Disclaimer</a></li>
          <li><a href="/legal/privacy/">Privacy</a></li>
          <li><a href="/legal/terms/">Terms of Use</a></li>
          <li><a href="/about/">About the Forum</a></li>
        </ul>
      </div>
    </div>
    <div class="af-footer-legal">
      <p>
        The Indian Advisory Forum for Legal &amp; Institutional Compliance presently operates as an
        independent voluntary public-interest initiative. It is not a government department or statutory
        regulatory authority. Official regulations and decisions of competent authorities prevail.
      </p>
      <p class="af-footer-copy">
        © {{ year }} Indian Advisory Forum for Legal &amp; Institutional Compliance
      </p>
    </div>
  </footer>
</template>
