/**
 * Hosting human-challenge parser tests (no DOM / no eval).
 * Run: node scripts/test-hosting-challenge.mjs
 */

import {
  parseHostingHumanCookie,
  shouldRetryHostingChallenge
} from '../docs/.vitepress/theme/lib/hostingChallenge.js'

let pass = 0
let fail = 0

function expect(ok, label) {
  if (ok) {
    console.log(`PASS  ${label}`)
    pass++
  } else {
    console.log(`FAIL  ${label}`)
    fail++
  }
}

const validBody = `<script>
document.cookie = "humans_21909=1";
document.location.reload(true)
</script>`

expect(parseHostingHumanCookie(validBody) === 'humans_21909', 'valid 409 humans_<digits>=1 challenge parsed')

expect(parseHostingHumanCookie('{"ok":true}') === null, 'normal JSON body: no cookie parse')

expect(
  parseHostingHumanCookie(`<script>document.cookie="evil=1";document.location.reload(true)</script>`) === null,
  'arbitrary cookie name rejected'
)

expect(
  parseHostingHumanCookie(`<script>eval("alert(1)")</script>`) === null,
  'arbitrary JavaScript never treated as challenge'
)

expect(
  parseHostingHumanCookie(`document.cookie = "humans_1=2"; document.location.reload(true)`) === null,
  'non-1 cookie value rejected'
)

expect(
  parseHostingHumanCookie(`document.cookie = "humans_abc=1"; document.location.reload(true)`) === null,
  'non-digit humans_ name rejected'
)

expect(
  parseHostingHumanCookie(`document.cookie = 'humans_42=1';document.location.reload(true)`) === 'humans_42',
  'single-quoted challenge accepted'
)

expect(
  shouldRetryHostingChallenge(200, true, validBody, false) === null,
  'normal 200 response: no retry'
)

expect(
  shouldRetryHostingChallenge(409, true, validBody, false) === 'humans_21909',
  'valid 409 challenge: retry allowed once'
)

expect(
  shouldRetryHostingChallenge(409, true, validBody, true) === null,
  'repeated 409: only one retry'
)

expect(
  shouldRetryHostingChallenge(409, true, 'malformed body without cookie', false) === null,
  'malformed 409 body: no cookie / no retry'
)

expect(
  shouldRetryHostingChallenge(409, false, validBody, false) === null,
  'cross-origin 409: no retry'
)

console.log(`\nSummary: ${pass} passed, ${fail} failed`)
process.exit(fail > 0 ? 1 : 0)
