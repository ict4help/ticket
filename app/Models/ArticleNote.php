<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Models\Article;
use Auth;

class ArticleNote extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $table = 'article_notes';
    protected $fillable = ['article_id', 'a_note', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    } 

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id')->withTrashed();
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
