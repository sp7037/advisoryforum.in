/**
 * Central registry of official regulator links.
 * Only publish URLs that have been verified against the live official site.
 * Unverified entries use TODO markers and must NOT be rendered as live links.
 */

export type OfficialLink = {
  label: string
  url: string | null
  note?: string
  verified: boolean
}

export type RegulatorEntry = {
  id: string
  name: string
  shortName: string
  sector: string
  path: string
  description: string
  officialLinks: OfficialLink[]
}

export const siteConfig = {
  name: 'Indian Advisory Forum for Legal & Institutional Compliance',
  shortName: 'Indian Advisory Forum',
  taglineLines: [
    'Independent Institutional Review',
    'Regulatory Compliance',
    'Public Interest'
  ] as const,
  domain: 'https://advisoryforum.in',
  email: 'secretary@advisoryforum.in',
  logoPath: '/assets/advisory-forum-logo.png',
  logoAlt: 'Indian Advisory Forum for Legal & Institutional Compliance emblem',
  contactDesk: 'Institutional Compliance & Public Interest Desk'
}

export const regulators: RegulatorEntry[] = [
  {
    id: 'nursing',
    name: 'Indian Nursing Council',
    shortName: 'INC',
    sector: 'Nursing Education',
    path: '/regulators/nursing/',
    description:
      'Regulatory knowledge centre for nursing education recognition, infrastructure, faculty, clinical facilities and related compliance themes.',
    officialLinks: [
      {
        label: 'Indian Nursing Council (official website)',
        url: 'https://www.indiannursingcouncil.org/',
        verified: true
      }
      // TODO: verify and add State Nursing Council portals where relevant
    ]
  },
  {
    id: 'medical',
    name: 'National Medical Commission',
    shortName: 'NMC',
    sector: 'Medical Education',
    path: '/regulators/medical/',
    description:
      'Regulatory knowledge centre for medical college establishment, undergraduate and postgraduate medical education, assessment and teaching hospitals.',
    officialLinks: [
      {
        label: 'National Medical Commission (official website)',
        url: 'https://www.nmc.org.in/',
        verified: true
      }
      // TODO: verify MARB / UGMEB / PGMEB specific portal URLs before publishing
    ]
  },
  {
    id: 'pharmacy',
    name: 'Pharmacy Council of India',
    shortName: 'PCI',
    sector: 'Pharmacy Education',
    path: '/regulators/pharmacy/',
    description:
      'Regulatory knowledge centre for pharmacy programmes, faculty, laboratories, building standards and approval processes.',
    officialLinks: [
      {
        label: 'Pharmacy Council of India (official website)',
        url: 'https://www.pci.nic.in/',
        verified: true
      }
      // TODO: verify State Pharmacy Council portals before listing
    ]
  },
  {
    id: 'legal-education',
    name: 'Bar Council of India',
    shortName: 'BCI',
    sector: 'Legal Education',
    path: '/regulators/legal-education/',
    description:
      'Regulatory knowledge centre for Centres of Legal Education, affiliation context, faculty, library and inspection themes.',
    officialLinks: [
      {
        label: 'Bar Council of India (official website)',
        url: 'https://www.barcouncilofindia.org/',
        verified: true
      }
    ]
  },
  {
    id: 'technical-education',
    name: 'All India Council for Technical Education',
    shortName: 'AICTE',
    sector: 'Technical Education',
    path: '/regulators/technical-education/',
    description:
      'Regulatory knowledge centre for technical programme approvals, infrastructure, faculty, laboratories and verification processes.',
    officialLinks: [
      {
        label: 'AICTE (official website)',
        url: 'https://www.aicte-india.org/',
        verified: true
      }
      // TODO: verify current approval process / portal URL before publishing
    ]
  },
  {
    id: 'teacher-education',
    name: 'National Council for Teacher Education',
    shortName: 'NCTE',
    sector: 'Teacher Education',
    path: '/regulators/teacher-education/',
    description:
      'Regulatory knowledge centre for recognised teacher education programmes, infrastructure, faculty and recognition processes.',
    officialLinks: [
      {
        label: 'NCTE (official website)',
        url: 'https://ncte.gov.in/',
        verified: true
      }
    ]
  },
  {
    id: 'school-education',
    name: 'Central Board of Secondary Education',
    shortName: 'CBSE',
    sector: 'School Affiliation',
    path: '/regulators/school-education/',
    description:
      'Knowledge centre on CBSE school affiliation, land and building, safety certificates, staff, records and mandatory disclosures. CBSE is addressed here as a school affiliation board, not a college regulator.',
    officialLinks: [
      {
        label: 'CBSE (official website)',
        url: 'https://www.cbse.gov.in/',
        verified: true
      }
      // TODO: verify current SARAS portal URL before publishing as a direct link
    ]
  },
  {
    id: 'indian-systems-medicine',
    name: 'National Commission for Indian System of Medicine',
    shortName: 'NCISM',
    sector: 'Indian Systems of Medicine',
    path: '/regulators/indian-systems-medicine/',
    description:
      'Regulatory knowledge centre for Ayurveda, Unani, Siddha and Sowa-Rigpa education standards, hospitals, faculty and assessment.',
    officialLinks: [
      {
        label: 'NCISM (official website)',
        url: 'https://ncismindia.org/',
        verified: true
      }
    ]
  },
  {
    id: 'homoeopathy',
    name: 'National Commission for Homoeopathy',
    shortName: 'NCH',
    sector: 'Homoeopathy',
    path: '/regulators/homoeopathy/',
    description:
      'Regulatory knowledge centre for homoeopathic medical education, assessment, faculty, hospital requirements and infrastructure themes.',
    officialLinks: [
      {
        label: 'National Commission for Homoeopathy (official website)',
        // TODO: confirm current official NCH domain before publishing a public link
        url: null,
        verified: false,
        note: 'Do not publish until the live official domain is re-confirmed.'
      }
    ]
  }
]

export function getRegulator(id: string): RegulatorEntry | undefined {
  return regulators.find((r) => r.id === id)
}

export function verifiedLinks(entry: RegulatorEntry): OfficialLink[] {
  return entry.officialLinks.filter((l) => l.verified && l.url)
}
