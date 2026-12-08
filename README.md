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

## Testing

The development suite uses PHP 8.3 or newer, Laravel 12, and PDO SQLite.

```sh
composer install
composer test
```
