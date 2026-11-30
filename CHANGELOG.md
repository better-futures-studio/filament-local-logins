# Changelog

All notable changes to `filament-local-logins` will be documented in this file.

## 1.7.0 - 2026-11-30

### Added

- `php artisan local-logins:url` prints a temporary signed URL that logs in as a configured account, for AI agents, browser automation, and scripts. Options: `--panel`, `--minutes` (default 5), and `--domain` for panels with several domains.
- Give a configured email a factory state, e.g. `admin@example.com:admin`, to create that user with `User::factory()->admin()`. States only apply when the user is created.

### Changed

- The login buttons and the login URL share one login path, so both run the same configured-email and `canAccessPanel()` checks. Login URLs stop working as soon as local logins are disabled for the panel.
- Panel routes registered before the plugin are kept on Filament 3.

**Full Changelog**: https://github.com/better-futures-studio/filament-local-logins/compare/1.6.0...1.7.0

## 1.6.0 - 2026-11-29

### Added

- Create a missing user for a configured email with the user model's factory. Opt in per panel with `ADMIN_PANEL_LOCAL_LOGINS_SHOULD_CREATE_USERS=true`; off by default. The model must use `HasFactory`, and its factory must fill every required column.

### Fixed

- Require Filament `^3.2.23`, the first 3.x release with `PanelsRenderHook`. Earlier 3.x releases could install but failed when the panel booted.

### Maintenance

- Let CI install Laravel 10 and 11, which Composer now blocks because of open security advisories.
- Pin GitHub Actions to commit SHAs and add a Dependabot cooldown.
- Add a security policy.

**Full Changelog**: https://github.com/better-futures-studio/filament-local-logins/compare/1.5.1...1.6.0

## 1.5.1 - 2026-08-10

### Fixes

- Keep local-login buttons full width on Filament 5 without requiring consumers to compile the package's Tailwind classes.
- Add regression coverage for the build-independent button layout.

**Full Changelog**: https://github.com/better-futures-studio/filament-local-logins/compare/1.5.0...1.5.1

## 1.5.0 - 2026-08-10

### Compatibility

- Add Filament 4 and 5 support while retaining Filament 3 compatibility.
- Add Livewire 4 and Laravel 13 support while retaining Livewire 3 and Laravel 10–12 compatibility.
- Support PHP 8.1–8.5, subject to the installed Laravel and Filament versions.
- Bridge the authentication page and response namespaces moved by Filament 4 while preserving the package's existing `LoginPage` API.

### Security and reliability

- Accept local-login actions only for email addresses configured for the current panel.
- Continue enforcing Filament's `canAccessPanel()` authorization check.
- Normalize configured email addresses and safely encode Livewire action arguments.
- Return no local accounts when the plugin is missing or disabled instead of throwing an exception.

### Tests and maintenance

- Replace the obsolete Pest 2 setup with a behavioral PHPUnit 10–13 test suite.
- Test nine representative combinations across Filament 3–5, Livewire 3–4, Laravel 10–13, PHP 8.1–8.5, Linux, and Windows.
- Update the GitHub Actions toolchain and merge the revalidated Dependabot pull requests [#21](https://github.com/better-futures-studio/filament-local-logins/pull/21), [#23](https://github.com/better-futures-studio/filament-local-logins/pull/23), [#24](https://github.com/better-futures-studio/filament-local-logins/pull/24), and [#25](https://github.com/better-futures-studio/filament-local-logins/pull/25).

**Full Changelog**: https://github.com/better-futures-studio/filament-local-logins/compare/1.4.0...1.5.0

## 1.4.0 - 2025-05-05

Add Laravel 12 support.

## 1.3.0 - 2025-02-12

Add `make()` method to match filament structure.

## 1.2.0 - 2024-04-14

### What's Changed

* Bump dependabot/fetch-metadata from 1.6.0 to 2.0.0 by @dependabot in https://github.com/better-futures-studio/filament-local-logins/pull/9
* Fix overriding custom login page issue. by @KarimAlii in https://github.com/better-futures-studio/filament-local-logins/pull/11

**Full Changelog**: https://github.com/better-futures-studio/filament-local-logins/compare/1.1.0...1.2.0

## 1.1.0 - 2024-03-17

### What's Changed

* Fix changelog update. by @KarimAlii in https://github.com/better-futures-studio/filament-local-logins/pull/4
* Bump ramsey/composer-install from 2 to 3 by @dependabot in https://github.com/better-futures-studio/filament-local-logins/pull/5
* Update for Laravel 11 by @sidis405 in https://github.com/better-futures-studio/filament-local-logins/pull/7

### New Contributors

* @sidis405 made their first contribution in https://github.com/better-futures-studio/filament-local-logins/pull/7

**Full Changelog**: https://github.com/better-futures-studio/filament-local-logins/compare/1.0.1...1.1.0

## 1.0.0 - 2024-01-27

Initial release
