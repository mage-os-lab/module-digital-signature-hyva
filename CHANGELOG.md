# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## [Unreleased]
### Changed
- README: the install command now requires `mage-os/module-digital-signature-hyva:^0.7`, and the
  note about pinning `^0.1` once a release is tagged is gone. Tagged releases exist since 0.7.7.

## [0.7.13] - 2026-12-21
### Fixed
- `Observer/RegisterModuleForHyvaConfig`: used the global `BP` constant, which PHPStan's
  standalone analysis of this repo (no real Magento bootstrap around it) can't see. Injected
  `Magento\Framework\Filesystem\DirectoryList` and used `getRoot()` instead - the exact same
  value at runtime, since `BP` is what seeds it during Magento's own bootstrap.

## [0.7.12] - 2026-12-21
### Fixed
- `composer.json`: re-added `magento/framework` as a genuine `require` (only it, not Core or
  hyva-themes) - `registration.php` calls `ComponentRegistrar::register()` at require-time, which
  needs the real class to exist, a fatal error rather than something PHPStan can report once the
  dependency went suggest-only.
- CI's `unit-test-extension` and `integration_test` jobs failed hard on this module's missing
  `Test/Unit`/`Test/Integration` directories (there is no test suite at all here). Disabled both.

## [0.7.11] - 2026-12-21
### Fixed
- `composer.json` still failed to install inside a full Magento project (CI's compile/unit-test/
  integration-test matrix, not just the standalone audit job that the previous release fixed):
  a dependency's own `repositories` section is never inherited by the project installing it, so
  `mage-os/module-digital-signature`'s VCS repository was invisible there regardless. Moved both
  it and `hyva-themes/magento2-theme-module` from `require` to `suggest` - this module has no
  actual PHP dependency on either (confirmed: no `use MageOS\DigitalSignature\...` anywhere), the
  only relationship being a `<sequence>` in `etc/module.xml`, which is advisory load-ordering,
  not an installability requirement. The package now resolves with zero custom repository
  configuration in any context.

## [0.7.10] - 2026-12-21
### Fixed
- `composer install`/`require` of this module failed on every CI run with "could not be found in
  any version": `mage-os/module-digital-signature` is VCS-only and had no `repositories` entry
  pointing at its GitHub repo (now added), and `hyva-themes/magento2-theme-module` lives on
  Hyva's own paid private Composer repository that CI has no credentials for - moved it from
  `require` to `suggest`, since the module's code has no actual PHP dependency on it (its
  Observer only reacts to the `hyva_config_generate_before` event by name).

## [0.7.8] - 2026-12-21
### Fixed
- `.github/dependabot.yml` dropped the `composer` ecosystem: both of this module's dependencies
  are unresolvable by Dependabot without extra config it cannot have
  (`mage-os/module-digital-signature` is VCS-only, `hyva-themes/magento2-theme-module` lives on
  Hyva's own paid private Composer repository), so every run failed with
  "could not be found in any version". Kept only the `github-actions` ecosystem.

## [0.7.7] - 2026-12-21
### Added
- Hyvä (Tailwind/Alpine) template for the cart page signature opt-in checkbox
  (`checkout/cart/signature.phtml`), replacing the Luma/RequireJS version.
- Hyvä template for the cart drawer (minicart) signature opt-in checkbox, registered in
  `cart-drawer.totals.before`.
- Hyvä template for the signed documents block on the customer order view
  (`order/signed_documents.phtml`), overriding the core block's Luma template.
- Observer on `hyva_config_generate_before` that registers this module's path in
  `app/etc/hyva-themes.json`, so `bin/magento hyva:config:generate` includes the Tailwind utility
  classes used by its templates.
