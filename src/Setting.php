<?php

namespace Yazan\Setting;

use Yazan\Setting\Interfaces\SettingInterface;
use Yazan\Setting\Models\Setting as Model;
use Yazan\Setting\Traits\Scope;

class Setting extends Model implements SettingInterface
{
    use Scope;

    public static function get($key, $group = 'default')
    {
        return static::globalGroup($group)->where('key', $key)->value('value');
    }

    public static function set($key, $value, $group = 'default')
    {
        return (new self)->newQuery()->updateOrCreate(
            ['key' => $key, 'model_type' => null, 'model_id' => null, 'group' => $group],
            ['value' => $value]
        );
    }

    public static function clear($key, $group = 'default')
    {
        $setting = static::globalGroup($group)->where('key', $key)->first();

        return $setting && $setting->delete();
    }

    public static function clean($key, $group = 'default')
    {
        return static::globalGroup($group)->where('key', $key)->update(['value' => null]);
    }

    public static function clearGroup($group = 'default')
    {
        return static::globalGroup($group)->delete();
    }

    public static function cleanGroup($group = 'default')
    {
        return static::globalGroup($group)->update(['value' => '']);
    }

    public static function group($group = 'default')
    {
        return static::globalGroup($group)->pluck('value', 'key')->all();
    }

    public static function groups()
    {
        $groups = [];
        foreach ((new self)->relationNull()->get(['group', 'key', 'value']) as $setting) {
            $groups[$setting->group][$setting->key] = $setting->value;
        }

        return $groups;
    }

    private static function globalGroup($group)
    {
        return (new self)->relationNull()->where('group', $group);
    }
}
