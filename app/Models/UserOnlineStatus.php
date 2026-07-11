<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOnlineStatus extends Model
{
    //
    protected $table = 'user_online_statuses';
    protected $fillable = ['user_id', 'is_online', 'last_login_at', 'last_logout_at', 'last_seen_at'];

    /*protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }*/

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
