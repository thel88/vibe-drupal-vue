# Vibe Landing Content Import

This module imports the FE mock JSON files from `web/vue/public/mock-api` into the Drupal content model created by `vibe_landing_content_model`.

What it does:

- Creates or updates singleton section nodes
- Creates or updates repeated child/item nodes
- Rebuilds entity reference relationships between section nodes and item nodes
- Imports `contact-submit.json` into the `landing_contact_submit` bundle

Usage:

1. Enable `vibe_landing_content_model`
2. Enable `vibe_landing_content_import`
3. Run database updates and clear cache

The importer runs on module install and can be re-run with the included update hook.
