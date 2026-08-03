<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = ['appname', 'appstatus', 'license', 'licenseserverpath', 'logoheight', 'logowidth', 'appemail', 'timezone', 'website', 'appversion', 'email_fetch_limit', 'email_fetch_folder', 'email_processed_folder', 'email_mark_seen', 'email_move_processed', 'mfastatus', 'cronjobstatus', 'useraction_status', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function userCreated()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function userUpdated()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
