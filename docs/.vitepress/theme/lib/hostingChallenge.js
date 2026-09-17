/**
 * Narrow hosting-provider human-verification cookie parser.
 * Only accepts humans_<digits>=1 from an exact challenge body pattern.
 * Never executes response JavaScript.
 */

/** @param {string} body */
export function parseHostingHumanCookie(body) {
  if (typeof body !== 'string' || body.length === 0 || body.length > 4000) {
    return null
  }

  // Exact expected challenge shape (allow minor whitespace variance).
  const challenge =
    /document\.cookie\s*=\s*["'](humans_\d+)=1["']\s*;?\s*document\.location\.reload\s*\(\s*true\s*\)/i
  const match = body.match(challenge)
  if (!match) {
    return null
  }

  const name = match[1]
  if (!/^humans_\d+$/.test(name)) {
    return null
  }

  return name
}

/**
 * Decide whether a hosting 409 challenge may trigger exactly one retry.
 * @param {number} status
 * @param {boolean} sameOrigin
 * @param {string} body
 * @param {boolean} alreadyRetried
 */
export function shouldRetryHostingChallenge(status, sameOrigin, body, alreadyRetried) {
  if (alreadyRetried) return null
  if (status !== 409) return null
  if (!sameOrigin) return null
  return parseHostingHumanCookie(body)
}

/** @param {string} name */
export function setHostingHumanCookie(name) {
  if (!/^humans_\d+$/.test(name)) {
    return false
  }
  const secure = typeof location !== 'undefined' && location.protocol === 'https:' ? '; Secure' : ''
  document.cookie = `${name}=1; Path=/; SameSite=Lax${secure}`
  return true
}
