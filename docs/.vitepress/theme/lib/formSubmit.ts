import { parseHostingHumanCookie, setHostingHumanCookie, shouldRetryHostingChallenge } from './hostingChallenge.js'

export type FormSubmitResult = {
  ok: boolean
  status: number
  data: Record<string, any>
  message: string
}

/**
 * Same-origin JSON form POST with a one-shot hosting 409 human-cookie fallback.
 */
export async function submitFormJson(
  url: string,
  payload: Record<string, unknown>,
  fallbackMessage = 'Unable to send your message. Please try again later.'
): Promise<FormSubmitResult> {
  const init: RequestInit = {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    credentials: 'same-origin',
    body: JSON.stringify(payload)
  }

  let res = await fetch(url, init)
  let rawText = await res.text()
  let retried = false

  const cookieName = shouldRetryHostingChallenge(
    res.status,
    isSameOriginUrl(url),
    rawText,
    retried
  )
  if (cookieName && setHostingHumanCookie(cookieName)) {
    retried = true
    // Retry the original POST once only — never loop.
    res = await fetch(url, init)
    rawText = await res.text()
  }

  let data: Record<string, any> = {}
  try {
    data = rawText ? JSON.parse(rawText) : {}
  } catch {
    data = {}
  }

  const message =
    (typeof data.message === 'string' && data.message) ||
    (res.ok ? 'Success.' : fallbackMessage)

  return {
    ok: res.ok && data.ok === true,
    status: res.status,
    data,
    message
  }
}

function isSameOriginUrl(url: string): boolean {
  try {
    if (typeof window === 'undefined' || !window.location) {
      return false
    }
    if (url.startsWith('/')) {
      return true
    }
    const target = new URL(url, window.location.href)
    return target.origin === window.location.origin
  } catch {
    return false
  }
}

export { parseHostingHumanCookie, setHostingHumanCookie, shouldRetryHostingChallenge }
