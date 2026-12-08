<?php

namespace Yazan\Setting\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as OrchestraTestCase;
use Yazan\Setting\SettingServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        require_once __DIR__ . '/../src/Databases/migrations/2022_01_30_100814_create_settings_table.php';
        (new \CreateSettingsTable())->up();

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('number')->nullable();
            $table->timestamps();
        });
    }

    protected function getPackageProviders($app)
    {
        return [SettingServiceProvider::class];
    }
}
