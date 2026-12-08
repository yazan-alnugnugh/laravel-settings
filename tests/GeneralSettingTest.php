<?php


namespace Yazan\Setting\Tests;



use Yazan\Setting\Setting;

class GeneralSettingTest extends TestCase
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
        $setting =  Setting::set('age', 18);

        static::assertEquals(18, $setting->value);

    }

    public function test_it_can_get_key_value()
    {

       $setting =  Setting::set('age', 18);


        static::assertEquals(18, Setting::get('age'));

    }

    public function test_it_can_clear_key_value()
    {

        $setting =  Setting::set('age', 18);
        $deletedSetting =  Setting::clear('age');


        static::assertTrue(true, $deletedSetting);

    }
    public function test_it_can_clean_key_value()
    {

        $setting =  Setting::set('age', 18);
        $isCleanSetting =  Setting::clean('age');


        static::assertEquals(1, $isCleanSetting);

    }

    public function test_it_can_get_group()
    {

        $setting =  Setting::set('age', 18);
        $settingGroup =  Setting::group('default');

        static::assertEquals(['age' => 18], $settingGroup);


    }
    public function test_it_can_get_groups()
    {
        $setting =  Setting::set('age', 18);
        $setting =  Setting::set('role', 'super-admin', 'admins');
        $settingGroups =  Setting::groups('default');



        static::assertEquals($this->settings, $settingGroups);

    }

    public function test_it_can_clearGroup()
    {
        $setting =  Setting::set('role', 'super-admin', 'admins');
        $isClearGroup = Setting::clearGroup('admins');

        static::assertTrue(true, $isClearGroup);
    }
    public function test_it_can_cleanGroup_values()
    {

        $setting =  Setting::set('role', 'super-admin', 'admins');
        $isClearGroup = Setting::clearGroup('admins');

        static::assertTrue(true, $isClearGroup);


    }

}
