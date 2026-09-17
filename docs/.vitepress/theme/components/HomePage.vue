<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { regulators, siteConfig } from '../../data/regulators'
import PrincipleCard from './PrincipleCard.vue'

const logoOk = ref(true)

const purposes = [
  {
    title: 'Understand Regulations',
    description:
      'Make institutional regulatory frameworks easier to read for institutions, professionals and the public.'
  },
  {
    title: 'Improve Compliance',
    description:
      'Encourage continuous, evidence-based compliance rather than inspection-day preparation alone.'
  },
  {
    title: 'Promote Accountability',
    description:
      'Support responsible verification of infrastructure, faculty, facilities and governance standards.'
  },
  {
    title: 'Support Public Interest',
    description:
      'Provide a structured channel for serious, evidence-based institutional compliance concerns.'
  }
]

const complianceAreas = [
  { title: 'Land & Building', href: '/compliance/land-building/', description: 'Site, premises and building-related compliance themes.' },
  { title: 'Faculty & Human Resources', href: '/compliance/faculty/', description: 'Staffing, qualifications and appointment documentation themes.' },
  { title: 'Laboratories & Facilities', href: '/compliance/laboratories/', description: 'Teaching laboratories, equipment and facility readiness.' },
  { title: 'Hospital / Clinical Facilities', href: '/compliance/hospital-clinical/', description: 'Clinical teaching and hospital linkage themes.' },
  { title: 'Inspection & Verification', href: '/compliance/inspection-verification/', description: 'How inspections relate to ongoing compliance.' },
  { title: 'Documentation & Records', href: '/compliance/documentation/', description: 'Record-keeping and documentary evidence practices.' },
  { title: 'Affiliation & Recognition', href: '/compliance/affiliation-recognition/', description: 'Recognition and affiliation contexts explained carefully.' },
  { title: 'Governance & Institutional Integrity', href: '/compliance/institutional-integrity/', description: 'Governance, transparency and integrity expectations.' }
]

const principles = [
  { title: 'Evidence Before Allegation', description: 'Serious concerns should rest on verifiable material, not rumour.' },
  { title: 'Accuracy Before Speed', description: 'Careful verification is preferred over hasty publication.' },
  { title: 'Regulatory Independence', description: 'Statutory authorities remain the decision-makers on regulatory outcomes.' },
  { title: 'Right of Response', description: 'Institutions should have a fair opportunity to respond where they are named.' },
  { title: 'Public Interest', description: 'Work is oriented to educational quality, integrity and public trust.' },
  { title: 'Responsible Disclosure', description: 'Information should be shared lawfully, proportionately and without harassment.' }
]

onMounted(() => {
  document.documentElement.classList.add('home-page')
})
</script>

<template>
  <div class="af-home">
    <section class="af-hero" aria-labelledby="hero-heading">
      <div class="af-hero-inner af-hero-with-emblem">
        <div>
          <p class="af-eyebrow af-hero-eyebrow">
            Institutional Standards • Public Interest
          </p>
          <h1 id="hero-heading">
            Strengthening Institutional<br />
            Compliance in India
          </h1>
          <p class="af-hero-lead">
            An independent public-interest initiative working to make institutional regulation easier to
            understand, encourage evidence-based compliance and support responsible engagement with
            India’s regulatory framework.
          </p>
          <div class="af-hero-actions">
            <a class="af-btn af-btn-primary" href="/regulators/">Explore Regulatory Frameworks</a>
            <a class="af-btn af-btn-secondary" href="/compliance/">Compliance Knowledge</a>
          </div>
          <a class="af-text-link" href="/public-interest/raise-a-concern/">
            Raise a Public-Interest Concern
          </a>
        </div>
        <div class="af-hero-emblem" aria-hidden="false">
          <img
            v-if="logoOk"
            :src="siteConfig.logoPath"
            :alt="siteConfig.logoAlt"
            width="96"
            height="96"
            @error="logoOk = false"
          />
        </div>
      </div>
    </section>

    <div class="af-clarification" role="note">
      <strong>Independent public-interest initiative.</strong>
      Not a government or statutory regulatory authority.
    </div>

    <section class="af-section" aria-labelledby="purpose-heading" style="background: var(--paper);">
      <div class="af-section-inner">
        <h2 id="purpose-heading">Our Purpose</h2>
        <p class="af-section-lead">
          Helping institutions and the public engage more clearly with India’s institutional regulatory
          environment—without claiming any statutory power.
        </p>
        <div class="af-grid af-grid-4">
          <article v-for="item in purposes" :key="item.title" class="af-card">
            <h3>{{ item.title }}</h3>
            <p>{{ item.description }}</p>
          </article>
        </div>
      </div>
    </section>

    <section class="af-section" aria-labelledby="regulators-heading">
      <div class="af-section-inner">
        <h2 id="regulators-heading">Regulatory Knowledge Centres</h2>
        <p class="af-section-lead">
          Sector pages organise official resources and compliance themes. They do not replace the
          regulations, notifications or decisions of the competent authorities.
        </p>
        <div class="af-grid af-grid-3">
          <article v-for="r in regulators" :key="r.id" class="af-card">
            <a :href="r.path">
              <h3>{{ r.sector }}</h3>
              <p>{{ r.name }} ({{ r.shortName }})</p>
              <span class="af-meta">Open knowledge centre</span>
            </a>
          </article>
        </div>
        <p style="margin-top: 1.25rem;">
          <a class="af-text-link" href="/regulators/">View all regulatory areas</a>
        </p>
      </div>
    </section>

    <section class="af-section" aria-labelledby="compliance-heading" style="background: var(--paper);">
      <div class="af-section-inner">
        <h2 id="compliance-heading">Core Compliance Areas</h2>
        <p class="af-section-lead">
          Cross-sector guides on themes institutions commonly need to understand. Requirements vary by
          regulator and must be verified against official sources.
        </p>
        <div class="af-grid af-grid-4">
          <article v-for="item in complianceAreas" :key="item.href" class="af-card">
            <a :href="item.href">
              <h3>{{ item.title }}</h3>
              <p>{{ item.description }}</p>
            </a>
          </article>
        </div>
      </div>
    </section>

    <section class="af-section" aria-labelledby="pi-heading">
      <div class="af-section-inner">
        <h2 id="pi-heading">Responsible Institutional Accountability</h2>
        <p class="af-section-lead">
          Serious concerns about institutional compliance should be specific, evidence-based, capable
          of verification and submitted responsibly. The Forum does not encourage unlawful conduct,
          harassment or unverified public accusation.
        </p>
        <a class="af-btn af-btn-primary" href="/public-interest/raise-a-concern/">How to Raise a Concern</a>
      </div>
    </section>

    <section class="af-section" aria-labelledby="guidance-heading" style="background: var(--paper);">
      <div class="af-section-inner">
        <h2 id="guidance-heading">Free Preliminary Guidance</h2>
        <p class="af-section-lead" style="margin-bottom: 0.75rem;">
          The Forum may provide preliminary institutional compliance guidance in the public interest,
          subject to available capacity.
        </p>
        <p style="max-width: 40rem; color: var(--muted); margin: 0 0 1rem; line-height: 1.6; font-size: 0.98rem;">
          This is informational and compliance-oriented assistance and does not constitute legal
          representation or a regulatory determination.
        </p>
        <a class="af-btn af-btn-secondary" href="/contact/">Contact for guidance</a>
      </div>
    </section>

    <section class="af-section" aria-labelledby="updates-heading">
      <div class="af-section-inner">
        <h2 id="updates-heading">Latest Regulatory Updates</h2>
        <p class="af-section-lead">
          Verified regulatory updates will appear here with clear source attribution. No fabricated
          notification numbers, dates or regulatory changes are published.
        </p>
        <div class="af-card" style="max-width: 40rem;">
          <span class="af-label af-label-note">Placeholder</span>
          <h3>No verified updates published yet</h3>
          <p>
            When official circulars, regulations or notices are reviewed and summarised, they will be
            listed on the
            <a href="/updates/">Updates</a>
            page with authority, document, date and source URL.
          </p>
        </div>
      </div>
    </section>

    <section class="af-section" aria-labelledby="principles-heading" style="background: var(--paper);">
      <div class="af-section-inner">
        <h2 id="principles-heading">Principles</h2>
        <p class="af-section-lead">
          These principles guide how the Forum approaches information, engagement and accountability.
        </p>
        <div class="af-grid af-grid-3">
          <PrincipleCard
            v-for="p in principles"
            :key="p.title"
            :title="p.title"
            :description="p.description"
          />
        </div>
        <p style="margin-top: 1.25rem;">
          <a class="af-text-link" href="/about/principles/">Read the full principles</a>
        </p>
      </div>
    </section>
  </div>
</template>

<style scoped>
.af-home :deep(a) {
  text-decoration: none;
}
</style>
