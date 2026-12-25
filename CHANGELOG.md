# Changelog

All notable changes to `shopper/customer-groups` will be documented in this file.

## v1.0.5 - 2026-12-25

> Built for Shopper 3.0 (RC), PHP 8.3+, Laravel 12.x / 13.x.
>
### Changed

- The `illuminate/*` packages are now required at `^12.77|^13.46` (was `^12.71|^13.40`). The previous constraint allowed Laravel releases covered by advisories published between 2026-10-20 and 2026-12-09, the last of them GHSA-4829-mfp9-g3rr. Laravel 12.77.0 and 13.46.0 are the first releases without a known advisory, and the next Shopper release requires the same versions.

Nothing changes in the add-on's own code.

### Upgrading

```bash
composer update "shopper/*" -W
```
`-W` lets Composer move `laravel/framework` to 12.77 or 13.46: without it, Composer keeps the locked Laravel and stays on customer-groups 1.0.4 without an error.

The previous release notes left `-W` out because every OpenSpout 4.x release was covered by GHSA-84qc-g7hh-cwgg. OpenSpout 4.33.1 fixes it inside Filament's constraint, so `-W` now moves OpenSpout to a patched version. It also brings `kirschbaum-development/eloquent-power-joins` 4.4.1, required by Filament, which fixes an SQL injection (PKSA-tkkk-wfhx-zrgy), and `spomky-labs/pki-framework` 1.6.5 or later, used by Laravel Passkeys (PKSA-5fcg-ymjr-sx1z).

If the add-on stays on its previous version, `composer why-not shopper/customer-groups 1.0.5` names the locked package that holds it back: add that package to the update command.

## v1.0.4 - 2026-12-24

> Built for Shopper 3.0 (RC), PHP 8.3+, Laravel 12.x / 13.x.
>
### Changed

- `shopper/framework` is now required at `^3.0.0-rc.15` (was `^3.0.0-rc.9`), the release the add-on is tested against.
- `livewire/livewire` is now required at `^4.4.9` (was `^4.4.8`). The previous constraint allowed Livewire 4.4.8, covered by GHSA-vw9g-2c4c-g767 (a changed Host header can bypass Livewire persistent middleware). Shopper 3.0.0-rc.15 already installs 4.4.9 or later through Filament 5.12.
- `laravel/pint` is now required at `^1.32.2` (was `^1.29`). The previous constraint allowed Pint versions covered by GHSA-x3fj-vxgr-g763 (arbitrary file write outside the project). Pint is a development dependency of the add-on: it is not installed in your application.

Nothing changes in the add-on's own code.

### Upgrading

```bash
composer update "shopper/*"
```
This release requires Shopper 3.0.0-rc.15, so every `shopper/*` package moves together. Leave out `-W`: Filament still requires OpenSpout 4.x, every version of which is covered by GHSA-84qc-g7hh-cwgg, and Composer 2.9 or later refuses them once `-W` lets it update `openspout/openspout`. Without `-W` the locked OpenSpout stays. The advisory covers the OpenSpout readers; Filament only uses its XLSX writer.

If the add-on stays on its previous version, `composer why-not shopper/customer-groups 1.0.4` names the locked package that holds it back: add that package to the update command.

## v1.0.3 - 2026-12-18

> Built for Shopper 3.0 (RC), PHP 8.3+, Laravel 12.x / 13.x.
>
### Fixed

- Adding members to a group keeps only customers. The member picker only offered customers, but the Livewire call accepted any user id, so a staff account with `customers.edit` could add an administrator to a group and give them its prices.

### Upgrading

```bash
composer update shopper/customer-groups shopper/framework -W
```
## v1.0.2 - 2026-12-01

> Built for Shopper 3.0 (RC), PHP 8.3+, Laravel 12.x / 13.x.
>
### Changed

- `filament/filament` is now required at `^5.12.1` (was `^5.8`). The previous constraint allowed Filament versions covered by 20 security advisories, among them a mounted action authorization bypass, stored XSS and private attachment exposure in the RichEditor, a multi-factor authentication bypass in multi-panel apps, and bundled Livewire requests mixing panel tenancy context.
- `livewire/livewire` is now required at `^4.4.8` (was `^4.1`). The previous constraint allowed Livewire versions covered by two security advisories: an authorization bypass in `#[Authorize]` and a DOM-based XSS (CVE-2026-81887).
- `illuminate/*` packages are now required at `^12.71|^13.40` (was `^12.68|^13.27`). This leaves out the Laravel versions affected by CVE-2026-128083 (task output injection in the concurrency process driver) and CVE-2026-102279 (XSS in the debug page).
- `shopper/framework` is now required at `^3.0.0-rc.9` (was `^3.0.0-rc.3`), the release the add-on is tested against.

Nothing changes in the add-on's own code.

### Upgrading

```bash
composer update shopper/customer-groups shopper/framework filament/filament livewire/livewire laravel/framework -W

```
Filament 5.12 requires Livewire 4.4.9 or later. Livewire asks to refresh pages already open in the browser after deploying that update: their next Livewire request fails until the page is reloaded.

## v1.0.1 - 2026-10-20

### Bug Fixes

* fix(install): insert the install command imports in the existing `use` block, register the addon in the first `Shopper::addons()` call only, and declare the illuminate, Filament, Livewire and Prompts dependencies by @mckenziearts in [#3](https://github.com/shopperlabs/customer-groups/pull/3)

**Full Changelog**: https://github.com/shopperlabs/customer-groups/compare/v1.0.0...v1.0.1

## v1.0.0 - 2026-09-25

> \[!IMPORTANT\]
> First release of Customer Groups, a free add-on for Shopper 3. Segment your customers into groups from the admin and reserve promotions for one or more of them.
>
### Installation

Shopper 3 is still a release candidate, so your application needs:

```json
"minimum-stability": "RC",
"prefer-stable": true



```
```bash
composer require shopper/customer-groups
php artisan shopper:customer-groups:install



```
The install command runs the migrations and registers the add-on in `AppServiceProvider`. To register it by hand:

```php
use Shopper\CustomerGroups\CustomerGroupsAddon;
use Shopper\Facades\Shopper;

Shopper::addons([
    new CustomerGroupsAddon,
]);



```
### New Features

- feat(admin): customer groups under Customers → Groups: create, edit, activate or deactivate, delete one by one or in bulk, with a member count per group ([#1](https://github.com/shopperlabs/customer-groups/pull/1))
- feat(admin): members slide-over: browse a group's members, add customers through the shared customer picker, remove them one by one or in bulk, open a customer profile
- feat(cart): **Specific groups** discount eligibility: a promotion can be reserved for one or more groups. The rule plugs into Shopper's eligibility registry, so cart validation, persistence and the admin discount form work without patching the core. Guests are asked to sign in, customers outside the targeted groups are refused.
- feat(core): `CustomerGroup` model with a public ULID, an `active()` scope and a `customers()` relation. Memberships are removed with the group.
- feat(console): `shopper:customer-groups:install` runs the migrations and registers the add-on, and stays idempotent when run twice ([#1](https://github.com/shopperlabs/customer-groups/pull/1))
- feat(admin): replaceable Livewire components through `usingLivewireComponents()`
- Translations in English, French and Spanish

### Requirements

- PHP `8.3+`
- Laravel `12.x` or `13.x`
- Shopper `^3.0.0-rc.2`, which also matches `3.0.0` stable

### Contributors

@mckenziearts

**Full Changelog**: https://github.com/shopperlabs/customer-groups/commits/v1.0.0
