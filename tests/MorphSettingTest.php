<?php

namespace Yazan\Setting\Tests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Yazan\Setting\Setting;
use Yazan\Setting\Traits\HasSetting;

class MorphSettingTest extends TestCase
{
    public function testCustomPrimaryKeyAndMorphAliasKeepSettingsIsolated()
    {
        $originalMap = Relation::morphMap();
        Relation::morphMap(['account' => SettingAccount::class]);

        try {
            $first = SettingAccount::create(['number' => 91, 'name' => 'First']);
            $second = SettingAccount::create(['number' => 92, 'name' => 'Second']);
            $first->setSetting('theme', 'dark');
            $first->setSetting('theme', 'light');
            $second->setSetting('theme', 'blue');
            Setting::set('theme', 'global');

            $this->assertSame('light', $first->getSetting('theme'));
            $this->assertSame(1, $first->setting()->count());
            $this->assertSame('account', $first->setting()->first()->model_type);
            $first->delete();

            $this->assertSame(0, $first->setting()->count());
            $this->assertSame('blue', $second->getSetting('theme'));
            $this->assertSame('global', Setting::get('theme'));
        } finally {
            Relation::morphMap($originalMap, false);
        }
    }
}

class SettingAccount extends Model
{
    use HasSetting;

    protected $table = 'users';
    protected $primaryKey = 'number';
    public $incrementing = false;
    protected $guarded = [];

    protected static function booted()
    {
        // Model-specific hooks can coexist with the settings trait.
    }
}
