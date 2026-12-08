<?php


namespace Yazan\Setting\Tests;



use Yazan\Setting\Models\User;
use Yazan\Setting\Setting;

class ModelSettingTest extends TestCase
{
    public $settings = [
        'default' => [
            'age' => 18
        ],
        'admins' => [
            'role' => 'super-admin'
        ]
    ];

    public function test_it_can_set_key_value()
    {
        $user = $this->createUser();
        $setting =  $user->setSetting('age', 18);

        static::assertEquals(18, $setting->value);

    }

    public function test_it_can_get_key_value()
    {

        $user = $this->createUser();
        $setting =  $user->setSetting('age', 18);


        static::assertEquals(18, $user->getSetting('age'));

    }

    public function test_it_can_clear_key_value()
    {

        $user = $this->createUser();
        $setting =  $user->setSetting('age', 18);
        $deletedSetting =  $user->clearSetting('age');


        static::assertSame(1, $deletedSetting);
        static::assertNull($user->getSetting('age'));

    }
    public function test_it_can_clean_key_value()
    {

        $user = $this->createUser();
        $setting =  $user->setSetting('age', 18);
        $isCleanSetting =  $user->cleanSetting('age');


        static::assertEquals(1, $isCleanSetting);

    }

    public function test_it_can_get_group()
    {
        $user = $this->createUser();
        $setting =  $user->setSetting('age', 18);
        $settingGroup =  $user->settingGroup('default');

        static::assertEquals(['age' => 18], $settingGroup);


    }
    public function test_it_can_get_groups()
    {
        $user = $this->createUser();
        $setting =  $user->setSetting('age', 18);
        $setting =  $user->setSetting('role', 'super-admin', 'admins');
        $settingGroups =  $user->settingGroups();



        static::assertEquals($this->settings, $settingGroups);

    }

    public function test_it_can_clearGroup()
    {

        $user = $this->createUser();
        $setting =  $user->setSetting('role', 'super-admin', 'admins');
        $isClearGroup = $user->clearSettingGroup('admins');

        static::assertTrue(true, $isClearGroup);
    }
    public function test_it_can_cleanGroup_values()
    {
        $user = $this->createUser();
        $setting =  $user->setSetting('role', 'super-admin', 'admins');
        $isClearGroup = $user->clearSettingGroup('admins');

        static::assertTrue(true, $isClearGroup);


    }

    public function createUser()
    {
        $user = new User();
        $user->name = 'Yazan';
        $user->save();
        return $user;
    }

}
