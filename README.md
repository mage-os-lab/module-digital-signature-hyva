# MageOS Digital Signature - Hyvä Frontend

Hyvä (Tailwind CSS / Alpine.js) storefront templates for
[MageOS_DigitalSignature](https://github.com/mage-os-lab/module-digital-signature). This is a
satellite module: it replaces only the Luma frontend templates with Tailwind/Alpine equivalents
and reuses the same backend (templates, document processing, providers, admin panel) unchanged.

## What it does

- **Cart page opt-in checkbox** (`checkout/cart/index`): the same signature opt-in rendered by the
  core module on Luma, restyled for Hyvä, with no RequireJS dependency (Alpine.js instead).
- **Cart drawer (minicart) opt-in checkbox**: the opt-in is also surfaced in Hyvä's cart drawer
  (`cart-drawer.totals.before`), so customers can see and change their choice without leaving the
  drawer.
- **Signed documents on the customer order view**: overrides the core
  `digitalsignature.order.signed_documents` block template with a Tailwind-styled version, reusing
  the same block class and view model.
- **Tailwind config registration**: an observer on `hyva_config_generate_before` registers this
  module's path in `app/etc/hyva-themes.json`, so `bin/magento hyva:config:generate` picks up the
  Tailwind utility classes used in its templates automatically.

No business logic lives here: validation, document generation, provider calls and admin
configuration are all handled by the core module. This package only swaps templates/layout and
registers Tailwind config.

## Requirements

- [`mage-os/module-digital-signature`](https://github.com/mage-os-lab/module-digital-signature)
  (core module), same Magento 2 / Mage-OS and PHP version support as the core module.
- `hyva-themes/magento2-theme-module` (Hyvä Theme installed and active on the store).

## Installation

```bash
composer config repositories.mage-os-digital-signature-hyva vcs https://github.com/mage-os-lab/module-digital-signature-hyva
composer require mage-os/module-digital-signature-hyva
bin/magento module:enable MageOS_DigitalSignatureHyva
bin/magento setup:upgrade
bin/magento hyva:config:generate
bin/magento setup:di:compile             # production mode only
bin/magento setup:static-content:deploy  # production mode only
```

Pin a version constraint (e.g. `:^0.1`) once a tagged release is available; until then Composer
resolves to the latest commit on the default branch.

The core module (`mage-os/module-digital-signature`) must already be installed and enabled; see
its [README](https://github.com/mage-os-lab/module-digital-signature#readme) for configuration of
providers, templates and triggers, which is identical regardless of theme.

## Development process

This module is developed with AI assistance (Claude, Anthropic) under human review: every change —
including commits — is authored or reviewed by the maintainer before being merged or published. AI
involvement is disclosed here for transparency; it does not change responsibility for the code,
which remains with the human maintainer.

## License

MIT, see [LICENSE](LICENSE).
