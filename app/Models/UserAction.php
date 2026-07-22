<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class UserAction extends Model
{
    //
    protected $table = 'user_actions';
    protected $fillable = ['action', 'app_table', 'app_record_id', 'ip', 'user_id', 'changes'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
