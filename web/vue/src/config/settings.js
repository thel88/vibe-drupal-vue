const provider = import.meta.env.VITE_CONTENT_PROVIDER || 'drupal'
const inferredDrupalBaseUrl = typeof window !== 'undefined'
  ? window.drupalSettings?.path?.baseUrl || ''
  : ''
const envDrupalBaseUrl = import.meta.env.VITE_DRUPAL_BASE_URL || ''

export const appSettings = {
  provider,
  mockBaseUrl: '/mock-api',
  drupalBaseUrl: (inferredDrupalBaseUrl || envDrupalBaseUrl).replace(/\/$/, ''),
  endpoints: {
    siteShell: {
      mock: 'site-shell',
      drupal: '/api/ielts-landing/site-shell',
    },
    mainMenu: {
      mock: 'main-menu',
      drupal: '/api/ielts-landing/main-menu',
    },
    heroBanner: {
      mock: 'hero-banner',
      drupal: '/api/ielts-landing/hero-banner',
    },
    aboutUs: {
      mock: 'about-us',
      drupal: '/api/ielts-landing/about-us',
    },
    services: {
      mock: 'services',
      drupal: '/api/ielts-landing/services',
    },
    news: {
      mock: 'news',
      drupal: '/api/ielts-landing/news',
    },
    contactForm: {
      mock: 'contact-form',
      drupal: '/api/ielts-landing/contact-form',
    },
    footer: {
      mock: 'footer',
      drupal: '/api/ielts-landing/footer',
    },
    contactSubmit: {
      mock: 'contact-submit',
      drupal: '/api/ielts-landing/contact-submit',
    },
  },
}
