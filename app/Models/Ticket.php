<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Models\Article;
use Auth;

class Ticket extends Model
{
    //
    use HasFactory, SoftDeletes;
    
    protected $table = 'tickets';
    protected $fillable = ['ticket_number', 'department_id', 'status', 'priority', 'title', 'customer', 'owner', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    /*public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }*/

    // We use this since on New tickets we do not know the user ID, so we scope by customer
    // In this way the customer can see your own tickets filtered by customer column related to user email
    public function scopeMine($query)
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isAgent()) {
            return $query->where('created_by', $user->id);
        }

        return $query->where(function ($q) use ($user) {
            $q->where('created_by', $user->id)
              ->orWhere('customer', $user->email);
        });
    }

    public function scopeOwner($query)
    {
        return $query->where('owner', auth()->id());
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'New');
    }

    public function scopeJunk($query)
    {
        return $query->where('status', 'Junk');
    }

    public function scopeNotJunk($query)
    {
        return $query->where('status', '!=', 'Junk');
    }

    public function assignedOwner()
    {
        return $this->belongsTo(User::class, 'owner')->withTrashed();
    }

    public function customerName()
    {
        return $this->belongsTo(User::class, 'customer', 'email')->withTrashed();
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function articlesWithTrashed()
    {
        return $this->hasMany(Article::class)->withTrashed();
    }

    public function articleNotes()
    {
        return $this->hasMany(ArticleNote::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class)->withTrashed();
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
