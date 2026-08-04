<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Auth;

class Article extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $table = 'articles';
    protected $fillable = ['ticket_id', 'ticket_number', 'a_from', 'a_to', 'a_cc', 'a_bcc', 'a_subject', 'a_body', 'direction', 'message_id', 'in_reply_to', 'references', 'mail_date', 'status', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }
    
    /*public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }*/

    // We use this since on New tickets we do not know the user ID, so we scope by a_from
    // In this way the customer can see your own tickets filtered by a_from column
    public function scopeMine($query)
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isAgent()) {
            return $query->where('created_by', $user->id);
        }

        return $query->where(function ($q) use ($user) {
            $q->where('created_by', $user->id)
              ->orWhere('a_from', $user->email);
        });
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id')->withTrashed();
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

    public function notes()
    {
        return $this->hasMany(ArticleNote::class)->withTrashed();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }
}
