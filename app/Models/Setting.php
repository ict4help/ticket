<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = ['appname', 'appstatus', 'timezone', 'imgheight', 'imgwidth', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function isEnabled(string $feature): bool
    {
        return $this->{$feature} === 'YES';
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
