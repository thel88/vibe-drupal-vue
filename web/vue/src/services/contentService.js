import { getJson, postJson } from './apiClient'

export async function fetchLandingPageContent() {
  const [
    siteShell,
    mainMenu,
    heroBanner,
    aboutUs,
    services,
    news,
    contactForm,
    footer,
  ] = await Promise.all([
    getJson('siteShell'),
    getJson('mainMenu'),
    getJson('heroBanner'),
    getJson('aboutUs'),
    getJson('services'),
    getJson('news'),
    getJson('contactForm'),
    getJson('footer'),
  ])

  return {
    siteShell,
    mainMenu,
    heroBanner,
    aboutUs,
    services,
    news,
    contactForm,
    footer,
  }
}

export async function submitContact(payload) {
  return postJson('contactSubmit', payload)
}
