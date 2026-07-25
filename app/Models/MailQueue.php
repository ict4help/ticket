<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailQueue extends Model
{
    //
    protected $table = 'mail_queues';
    protected $fillable = ['article_id', 'status', 'attempts', 'available_at', 'sent_at', 'error', 'created_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
