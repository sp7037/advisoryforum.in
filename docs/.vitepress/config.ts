import { defineConfig } from 'vitepress'
import { siteConfig } from './data/regulators'

const siteTitle = siteConfig.name
const siteDescription =
  'Independent public-interest platform for Indian institutional regulation, compliance knowledge, regulatory resources and evidence-based institutional accountability.'

export default defineConfig({
  lang: 'en-IN',
  title: siteTitle,
  description: siteDescription,
  cleanUrls: true,
  lastUpdated: true,
  ignoreDeadLinks: false,

  head: [
    ['link', { rel: 'icon', href: '/assets/favicon-32.png', type: 'image/png', sizes: '32x32' }],
    ['link', { rel: 'icon', href: '/assets/advisory-forum-logo.png', type: 'image/png', sizes: 'any' }],
    ['link', { rel: 'apple-touch-icon', href: '/assets/apple-touch-icon.png', sizes: '180x180' }],
    ['meta', { name: 'theme-color', content: '#082B5C' }],
    ['meta', { name: 'author', content: siteTitle }],
    ['meta', { name: 'robots', content: 'index, follow' }],
    ['meta', { property: 'og:type', content: 'website' }],
    ['meta', { property: 'og:site_name', content: siteTitle }],
    ['meta', { property: 'og:locale', content: 'en_IN' }],
    // TODO: replace emblem-only OG image with a dedicated 1200×630 social card
    // (emblem + “Indian Advisory Forum” + “Legal & Institutional Compliance” + advisoryforum.in)
    ['meta', { name: 'twitter:card', content: 'summary' }],
    [
      'script',
      { type: 'application/ld+json' },
      JSON.stringify({
        '@context': 'https://schema.org',
        '@type': 'Organization',
        name: siteTitle,
        url: siteConfig.domain,
        email: siteConfig.email,
        description: siteDescription,
        logo: `${siteConfig.domain}/assets/advisory-forum-logo.png`
      })
    ]
  ],

  sitemap: {
    hostname: siteConfig.domain
  },

  transformPageData(pageData) {
    const path = pageData.relativePath.replace(/(index\.md|\.md)$/, '').replace(/\/$/, '')
    const canonicalPath = path === '' ? '/' : `/${path}/`
    const canonical = `${siteConfig.domain}${canonicalPath}`
    const title =
      pageData.frontmatter.title ||
      pageData.title ||
      siteTitle
    const description = pageData.frontmatter.description || siteDescription
    const isHome = pageData.relativePath === 'index.md'
    const pageTitle = isHome ? siteTitle : `${title} | Indian Advisory Forum`

    pageData.frontmatter.head ??= []
    pageData.frontmatter.head.push(
      ['link', { rel: 'canonical', href: canonical }],
      ['meta', { property: 'og:title', content: pageTitle }],
      ['meta', { property: 'og:description', content: description }],
      ['meta', { property: 'og:url', content: canonical }],
      ['meta', { property: 'og:image', content: `${siteConfig.domain}/assets/advisory-forum-logo.png` }],
      ['meta', { name: 'twitter:title', content: pageTitle }],
      ['meta', { name: 'twitter:description', content: description }],
      ['meta', { name: 'twitter:image', content: `${siteConfig.domain}/assets/advisory-forum-logo.png` }]
    )

    if (isHome) {
      pageData.title = siteTitle
      pageData.description = siteDescription
    }
  },

  themeConfig: {
    logo: {
      src: '/assets/advisory-forum-logo.png',
      alt: siteConfig.logoAlt
    },
    siteTitle: 'Indian Advisory Forum',
    nav: [
      { text: 'Home', link: '/' },
      {
        text: 'About',
        link: '/about/',
        items: [
          { text: 'About the Forum', link: '/about/' },
          { text: 'Vision & Mission', link: '/about/vision-mission/' },
          { text: 'Objectives', link: '/about/objectives/' },
          { text: 'Principles', link: '/about/principles/' },
          { text: 'Governance', link: '/about/governance/' }
        ]
      },
      {
        text: 'Regulators',
        link: '/regulators/',
        items: [
          { text: 'All regulatory areas', link: '/regulators/' },
          { text: 'Nursing (INC)', link: '/regulators/nursing/' },
          { text: 'Medical (NMC)', link: '/regulators/medical/' },
          { text: 'Pharmacy (PCI)', link: '/regulators/pharmacy/' },
          { text: 'Legal Education (BCI)', link: '/regulators/legal-education/' },
          { text: 'Technical Education (AICTE)', link: '/regulators/technical-education/' },
          { text: 'Teacher Education (NCTE)', link: '/regulators/teacher-education/' },
          { text: 'School Affiliation (CBSE)', link: '/regulators/school-education/' },
          { text: 'Indian Systems of Medicine (NCISM)', link: '/regulators/indian-systems-medicine/' },
          { text: 'Homoeopathy (NCH)', link: '/regulators/homoeopathy/' }
        ]
      },
      {
        text: 'Compliance',
        link: '/compliance/',
        items: [
          { text: 'Compliance overview', link: '/compliance/' },
          { text: 'Land & Building', link: '/compliance/land-building/' },
          { text: 'Faculty & Human Resources', link: '/compliance/faculty/' },
          { text: 'Laboratories & Facilities', link: '/compliance/laboratories/' },
          { text: 'Hospital / Clinical', link: '/compliance/hospital-clinical/' },
          { text: 'Inspection & Verification', link: '/compliance/inspection-verification/' },
          { text: 'Documentation & Records', link: '/compliance/documentation/' },
          { text: 'Affiliation & Recognition', link: '/compliance/affiliation-recognition/' },
          { text: 'Institutional Integrity', link: '/compliance/institutional-integrity/' }
        ]
      },
      {
        text: 'Resources',
        link: '/resources/',
        items: [
          { text: 'Resources overview', link: '/resources/' },
          { text: 'Official Portals', link: '/resources/official-portals/' },
          { text: 'Acts & Regulations', link: '/resources/acts-regulations/' },
          { text: 'Grievance Channels', link: '/resources/grievance-channels/' }
        ]
      },
      {
        text: 'Public Interest',
        link: '/public-interest/',
        items: [
          { text: 'Overview', link: '/public-interest/' },
          { text: 'Raise a Concern', link: '/public-interest/raise-a-concern/' },
          { text: 'Evidence Guidance', link: '/public-interest/evidence-guidance/' },
          { text: 'Responsible Reporting', link: '/public-interest/responsible-reporting/' },
          { text: 'Confidentiality', link: '/public-interest/confidentiality/' }
        ]
      },
      { text: 'Updates', link: '/updates/' },
      { text: 'Contact', link: '/contact/' },
      {
        text: 'Raise a Concern',
        link: '/public-interest/raise-a-concern/',
        activeMatch: '/public-interest/raise-a-concern'
      }
    ],

    sidebar: {
      '/about/': [
        {
          text: 'About',
          items: [
            { text: 'About the Forum', link: '/about/' },
            { text: 'Vision & Mission', link: '/about/vision-mission/' },
            { text: 'Objectives', link: '/about/objectives/' },
            { text: 'Principles', link: '/about/principles/' },
            { text: 'Governance', link: '/about/governance/' }
          ]
        }
      ],
      '/regulators/': [
        {
          text: 'Regulatory Knowledge Centres',
          items: [
            { text: 'Overview', link: '/regulators/' },
            { text: 'Nursing (INC)', link: '/regulators/nursing/' },
            { text: 'Medical (NMC)', link: '/regulators/medical/' },
            { text: 'Pharmacy (PCI)', link: '/regulators/pharmacy/' },
            { text: 'Legal Education (BCI)', link: '/regulators/legal-education/' },
            { text: 'Technical Education (AICTE)', link: '/regulators/technical-education/' },
            { text: 'Teacher Education (NCTE)', link: '/regulators/teacher-education/' },
            { text: 'School Affiliation (CBSE)', link: '/regulators/school-education/' },
            { text: 'Indian Systems of Medicine (NCISM)', link: '/regulators/indian-systems-medicine/' },
            { text: 'Homoeopathy (NCH)', link: '/regulators/homoeopathy/' }
          ]
        }
      ],
      '/compliance/': [
        {
          text: 'Compliance Knowledge',
          items: [
            { text: 'Overview', link: '/compliance/' },
            { text: 'Land & Building', link: '/compliance/land-building/' },
            { text: 'Faculty & Human Resources', link: '/compliance/faculty/' },
            { text: 'Laboratories & Facilities', link: '/compliance/laboratories/' },
            { text: 'Hospital / Clinical', link: '/compliance/hospital-clinical/' },
            { text: 'Inspection & Verification', link: '/compliance/inspection-verification/' },
            { text: 'Documentation & Records', link: '/compliance/documentation/' },
            { text: 'Affiliation & Recognition', link: '/compliance/affiliation-recognition/' },
            { text: 'Institutional Integrity', link: '/compliance/institutional-integrity/' }
          ]
        }
      ],
      '/public-interest/': [
        {
          text: 'Public Interest',
          items: [
            { text: 'Overview', link: '/public-interest/' },
            { text: 'Raise a Concern', link: '/public-interest/raise-a-concern/' },
            { text: 'Evidence Guidance', link: '/public-interest/evidence-guidance/' },
            { text: 'Responsible Reporting', link: '/public-interest/responsible-reporting/' },
            { text: 'Confidentiality', link: '/public-interest/confidentiality/' }
          ]
        }
      ],
      '/resources/': [
        {
          text: 'Resources',
          items: [
            { text: 'Overview', link: '/resources/' },
            { text: 'Official Portals', link: '/resources/official-portals/' },
            { text: 'Acts & Regulations', link: '/resources/acts-regulations/' },
            { text: 'Grievance Channels', link: '/resources/grievance-channels/' }
          ]
        }
      ],
      '/updates/': [
        {
          text: 'Updates',
          items: [{ text: 'Regulatory Updates', link: '/updates/' }]
        }
      ],
      '/legal/': [
        {
          text: 'Legal',
          items: [
            { text: 'Disclaimer', link: '/legal/disclaimer/' },
            { text: 'Privacy', link: '/legal/privacy/' },
            { text: 'Terms of Use', link: '/legal/terms/' },
            { text: 'Editorial Policy', link: '/legal/editorial-policy/' },
            { text: 'Corrections Policy', link: '/legal/corrections-policy/' }
          ]
        }
      ]
    },

    search: {
      provider: 'local',
      options: {
        detailedView: true,
        miniSearch: {
          searchOptions: {
            fuzzy: 0.2,
            prefix: true
          }
        }
      }
    },

    socialLinks: [],

    footer: {
      message:
        'Independent voluntary public-interest initiative. Not a government or statutory regulatory authority.',
      copyright: `© ${new Date().getFullYear()} Indian Advisory Forum for Legal & Institutional Compliance`
    },

    outline: {
      level: [2, 3],
      label: 'On this page'
    },

    docFooter: {
      prev: 'Previous',
      next: 'Next'
    },

    returnToTopLabel: 'Return to top',
    sidebarMenuLabel: 'Menu',
    darkModeSwitchLabel: 'Appearance',
    lightModeSwitchTitle: 'Switch to light theme',
    darkModeSwitchTitle: 'Switch to dark theme'
  },

  markdown: {
    headers: {
      level: [2, 3]
    }
  },

  vite: {
    server: {
      port: 5173,
      proxy: {
        // Local XAMPP: http://127.0.0.1/advisoryforum.in/server/api/*
        '/api': {
          target: 'http://127.0.0.1',
          changeOrigin: true,
          rewrite: (path: string) => `/advisoryforum.in/server${path}`
        }
      }
    }
  }
})
