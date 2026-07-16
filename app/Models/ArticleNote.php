<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Article;
use Auth;

class ArticleNote extends Model
{
    //
    use HasFactory;

    protected $table = 'article_notes';
    protected $fillable = ['article_id', 'a_note', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
