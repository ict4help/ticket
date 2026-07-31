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
    protected $fillable = ['ticket_number', 'status', 'priority', 'title', 'customer', 'owner', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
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
        return $this->belongsTo(Customer::class, 'customer', 'email');
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function articleNotes()
    {
        return $this->hasMany(ArticleNote::class);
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
