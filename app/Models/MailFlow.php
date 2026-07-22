<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailFlow extends Model
{
    //
    protected $table = 'mail_flows';
    protected $fillable = ['article_id', 'mail_status', 'status'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
