# Vibe Landing Content Model

This module creates Drupal node bundles and fields that map to the mock API structure in:

- `web/vue/public/mock-api/site-shell.json`
- `web/vue/public/mock-api/main-menu.json`
- `web/vue/public/mock-api/hero-banner.json`
- `web/vue/public/mock-api/about-us.json`
- `web/vue/public/mock-api/services.json`
- `web/vue/public/mock-api/news.json`
- `web/vue/public/mock-api/contact-form.json`
- `web/vue/public/mock-api/footer.json`

Install flow:

1. Enable the module.
2. Rebuild caches.
3. Create content entries for each bundle.

The model is normalized into container node types plus item node types so repeated JSON arrays can be represented cleanly with entity references.
