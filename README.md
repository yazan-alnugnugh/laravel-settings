# Laravel Settings

[![Documentation](https://img.shields.io/badge/documentation-GitHub%20Pages-2854a5)](https://yazan-alnugnugh.github.io/laravel-settings/)
[![GitHub tag](https://img.shields.io/github/v/tag/yazan-alnugnugh/laravel-settings?sort=semver&label=GitHub%20tag)](https://github.com/yazan-alnugnugh/laravel-settings/tags)
[![Build and tests](https://github.com/yazan-alnugnugh/laravel-settings/actions/workflows/tests.yml/badge.svg)](https://github.com/yazan-alnugnugh/laravel-settings/actions/workflows/tests.yml)
[![Packagist version](https://img.shields.io/packagist/v/yazan/laravel-settings)](https://packagist.org/packages/yazan/laravel-settings)
[![Packagist downloads](https://img.shields.io/packagist/dt/yazan/laravel-settings)](https://packagist.org/packages/yazan/laravel-settings)
[![MIT license](https://img.shields.io/badge/license-MIT-slate)](https://github.com/yazan-alnugnugh/laravel-settings/blob/master/LICENSE)

[Documentation and interactive playground](https://yazan-alnugnugh.github.io/laravel-settings/)

Store application-wide settings and settings attached to individual Eloquent models. Values are stored as nullable strings, grouped under a name that defaults to `default`.

## Installation

```sh
composer require yazan/laravel-settings
php artisan vendor:publish --provider="Yazan\Setting\SettingServiceProvider" --tag=settings
php artisan migrate
```

## Global settings

```php
use Yazan\Setting\Setting;

Setting::set('theme', 'dark', 'appearance');
Setting::get('theme', 'appearance'); // 'dark'
Setting::group('appearance');       // ['theme' => 'dark']
Setting::groups();                  // Settings keyed by group
```

`clear()` deletes one key and `clearGroup()` deletes the group's rows. `clean()` sets a value to `null`. `cleanGroup()` sets each value in the group to an empty string.

## Model settings

Add `Yazan\Setting\Traits\HasSetting` to an Eloquent model, then call:

```php
$user->setSetting('theme', 'light', 'appearance');
$user->getSetting('theme', 'appearance');
$user->settingGroup('appearance');
$user->settings;
$user->clearSetting('theme', 'appearance');
```

Deleting a model through Eloquent deletes its settings. If you add or change a morph map on an existing installation, migrate stored `settings.model_type` values to the new aliases.

## Upgrade

The 1.2 release adds Laravel 13 support. It uses the existing `settings` table and introduces no migration or data backfill.

1. Start on a branch and keep the deployed build, `composer.json`, and `composer.lock` for rollback. Back up the database and verify that you can restore it.
2. For a package-only upgrade, update the package constraint and preview Composer's changes before applying them.

```sh
composer require "yazan/laravel-settings:^1.2" --no-update
composer update yazan/laravel-settings --with-all-dependencies --dry-run
composer update yazan/laravel-settings --with-all-dependencies
composer show yazan/laravel-settings
```

3. Use a database snapshot on staging. Verify that global and per-model values still resolve in the same groups, including values stored as null. Update a known setting, confirm it changes in place, and check that an unrelated user's setting stays intact.
4. Deploy the tested lockfile with `composer install`. If the package needs to be rolled back, redeploy the previous application build and lockfile.

If you are also moving the application from Laravel 12 to 13, use PHP 8.3 or later and review the framework's breaking changes. Update the application's Laravel dependencies and this package constraint on the same branch, then resolve and test the full dependency set before deploying. [Laravel 13 upgrade guide](https://laravel.com/docs/13.x/upgrade)

### Existing tables and Laravel Settings 1.0

- Keep the existing published migration and its recorded entry in your migrations table. The vendor:publish step is for fresh installs. Avoid forcing a republish, re-running the create-table migration, or using `migrate:fresh` on a database with settings you need to keep.
- If you previously relied on the original 1.0 behavior of `$model->clearSetting($key)` doing nothing for the default group, review that call. Starting with 1.1 it deletes the key in `default`. Pass the group explicitly where the target matters.
- If your app introduces or changes a morph map as a separate change, inventory the old `settings.model_type` values and migrate them to the new aliases in an app-owned migration. Keep model IDs, groups, and keys intact.


## Testing

The development suite uses PHP 8.3 or newer and PDO SQLite. CI tests Laravel 12 and Laravel 13.

```sh
composer install
composer test
```
