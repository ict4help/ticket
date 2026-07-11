<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;
use Auth;

class Article extends Model
{
    //
    use HasFactory;

    protected $table = 'articles';
    protected $fillable = ['ticket_id', 'ticket_number', 'a_from', 'a_to', 'a_cc', 'a_bcc', 'a_subject', 'a_body', 'direction', 'is_html', 'message_id', 'in_reply_to', 'references', 'mail_date', 'status', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function mailQueue()
    {
        return $this->hasOne(MailQueue::class, 'article_id');
    }

    public function mailFlows()
    {
        return $this->hasMany(MailFlow::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
