<?php

namespace Yazan\Setting\Tests;

use Illuminate\Support\Facades\DB;
use Yazan\Setting\Models\User;
use Yazan\Setting\Setting;

class ExistingSettingsTest extends TestCase
{
    public function testExistingGlobalAndModelRowsSurviveAnUpgrade(): void
    {
        $user = User::create(['name' => 'Existing user']);
        $globalId = DB::table('settings')->insertGetId([
            'key' => 'theme',
            'group' => 'appearance',
            'value' => 'system',
            'model_type' => null,
            'model_id' => null,
        ]);
        $modelId = DB::table('settings')->insertGetId([
            'key' => 'theme',
            'group' => 'appearance',
            'value' => 'light',
            'model_type' => $user->getMorphClass(),
            'model_id' => $user->getKey(),
        ]);

        $this->assertSame('system', Setting::get('theme', 'appearance'));
        $this->assertSame('light', $user->getSetting('theme', 'appearance'));
        $this->assertSame($modelId, $user->setSetting('theme', 'dark', 'appearance')->getKey());

        $this->assertDatabaseCount('settings', 2);
        $this->assertDatabaseHas('settings', ['id' => $modelId, 'value' => 'dark']);
        $this->assertDatabaseHas('settings', ['id' => $globalId, 'value' => 'system']);
    }
}
