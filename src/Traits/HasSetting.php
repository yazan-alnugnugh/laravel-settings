<?php

namespace Yazan\Setting\Traits;

use Yazan\Setting\Setting;

trait HasSetting
{
    public function getSetting($key, $group = 'default')
    {
        return $this->setting()->where('key', $key)->where('group', $group)->value('value');
    }

    public function setSetting($key, $value = null, $group = 'default')
    {
        return $this->setting()->updateOrCreate(
            ['key' => $key, 'group' => $group],
            ['value' => $value]
        );
    }

    public function clearSetting($key, $group = 'default')
    {
        return $this->setting()->where('key', $key)->where('group', $group)->delete();
    }

    public function cleanSetting($key, $group = 'default')
    {
        return $this->setting()->where('key', $key)->where('group', $group)->update(['value' => null]);
    }

    public function clearSettingGroup($group = 'default')
    {
        return $this->setting()->where('group', $group)->delete();
    }

    public function cleanSettingGroup($group = 'default')
    {
        return $this->setting()->where('group', $group)->update(['value' => '']);
    }

    public function settingGroup($group = 'default')
    {
        return $this->setting()->where('group', $group)->pluck('value', 'key')->all();
    }

    public function settingGroups()
    {
        $groups = [];
        foreach ($this->setting()->get(['group', 'key', 'value']) as $setting) {
            $groups[$setting->group][$setting->key] = $setting->value;
        }

        return $groups;
    }

    public function getSettingsAttribute()
    {
        return $this->settingGroups();
    }

    public function setting()
    {
        return $this->morphMany(Setting::class, 'model');
    }

    protected static function bootHasSetting()
    {
        static::deleted(function ($model) {
            $model->setting()->delete();
        });
    }
}
