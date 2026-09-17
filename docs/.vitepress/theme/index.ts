import type { Theme } from 'vitepress'
import DefaultTheme from 'vitepress/theme'
import Layout from './Layout.vue'
import './custom.css'

import RegulatorCard from './components/RegulatorCard.vue'
import ComplianceCard from './components/ComplianceCard.vue'
import SourcePanel from './components/SourcePanel.vue'
import DisclaimerBox from './components/DisclaimerBox.vue'
import StatusBadge from './components/StatusBadge.vue'
import PrincipleCard from './components/PrincipleCard.vue'
import Breadcrumbs from './components/Breadcrumbs.vue'
import ContactCTA from './components/ContactCTA.vue'
import PublicInterestNotice from './components/PublicInterestNotice.vue'
import HomePage from './components/HomePage.vue'
import ContactForm from './components/ContactForm.vue'
import ConcernForm from './components/ConcernForm.vue'

export default {
  extends: DefaultTheme,
  Layout,
  enhanceApp({ app }) {
    app.component('RegulatorCard', RegulatorCard)
    app.component('ComplianceCard', ComplianceCard)
    app.component('SourcePanel', SourcePanel)
    app.component('DisclaimerBox', DisclaimerBox)
    app.component('StatusBadge', StatusBadge)
    app.component('PrincipleCard', PrincipleCard)
    app.component('Breadcrumbs', Breadcrumbs)
    app.component('ContactCTA', ContactCTA)
    app.component('PublicInterestNotice', PublicInterestNotice)
    app.component('HomePage', HomePage)
    app.component('ContactForm', ContactForm)
    app.component('ConcernForm', ConcernForm)
  }
} satisfies Theme
