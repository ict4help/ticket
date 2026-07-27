<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

class AppSettingHelper
{
    public static function get(): ?Setting
    {
        static $appSettingsHelper = false;

        if ($appSettingsHelper !== false) {
            return $appSettingsHelper;
        }

        try {

            if (!Schema::hasTable('settings')) {
                return $appSettingsHelper = null;
            }

            return $appSettingsHelper = Setting::first();

        } catch (\Throwable $e) {

            return $appSettingsHelper = null;

        }
    }
}