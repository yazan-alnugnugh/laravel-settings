<?php

namespace Yazan\Setting;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\ServiceProvider;

class SettingServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->booting(function () {
            AliasLoader::getInstance()->alias('Setting', Setting::class);
        });
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . '/Databases/migrations' => database_path('migrations'),
        ], 'settings');
    }
}
