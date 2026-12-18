# Changelog

All notable changes to `shopper/customer-groups` will be documented in this file.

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
