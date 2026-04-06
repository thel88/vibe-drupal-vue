import { appSettings } from '../config/settings'

function joinUrl(base, path) {
  const normalizedBase = base ? base.replace(/\/$/, '') : ''
  const normalizedPath = path.startsWith('/') ? path : `/${path}`

  return `${normalizedBase}${normalizedPath}`
}

function buildUrl(endpointKey) {
  const endpoint = appSettings.endpoints[endpointKey]

  if (!endpoint) {
    throw new Error(`Unknown endpoint key: ${endpointKey}`)
  }

  if (appSettings.provider === 'drupal') {
    return joinUrl(appSettings.drupalBaseUrl, endpoint.drupal)
  }

  return `${appSettings.mockBaseUrl}/${endpoint.mock}.json`
}

export async function getJson(endpointKey) {
  const url = buildUrl(endpointKey)
  const response = await fetch(url)

  if (!response.ok) {
    throw new Error(`Failed to load ${endpointKey}: ${response.status}`)
  }

  const contentType = response.headers.get('content-type') || ''
  if (!contentType.includes('application/json')) {
    const body = await response.text()
    const preview = body.slice(0, 80).replace(/\s+/g, ' ').trim()
    throw new Error(`Expected JSON from ${url}, received ${contentType || 'unknown'}: ${preview}`)
  }

  return response.json()
}

export async function postJson(endpointKey, payload) {
  if (appSettings.provider === 'mock') {
    await new Promise((resolve) => setTimeout(resolve, 500))
    const response = await fetch(buildUrl(endpointKey))

    if (!response.ok) {
      throw new Error(`Failed to load mock submit ${endpointKey}: ${response.status}`)
    }

    const result = await response.json()
    return {
      ...result,
      ok: true,
      payload,
    }
  }

  const url = buildUrl(endpointKey)
  const response = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(payload),
  })

  if (!response.ok) {
    throw new Error(`Failed to submit ${endpointKey}: ${response.status}`)
  }

  const contentType = response.headers.get('content-type') || ''
  if (!contentType.includes('application/json')) {
    const body = await response.text()
    const preview = body.slice(0, 80).replace(/\s+/g, ' ').trim()
    throw new Error(`Expected JSON from ${url}, received ${contentType || 'unknown'}: ${preview}`)
  }

  return response.json()
}
