<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Services\ArticleService;
use App\Models\ArticleNote;
use App\Models\Article;

class ArticleNoteFactory extends Factory
{
    protected $model = ArticleNote::class;

    public function definition(): array
    {       

        $article = Article::inRandomOrder()->first();

        $note = collect(range(1, rand(3, 8)))->map(fn () => '<p>'.fake()->paragraph().'</p>')->implode("\n");
        
        $notePath = ArticleService::saveNoteBody($article->ticket, $article, $note);

        return [
            'article_id'    => $article?->id ?? 1,
            'a_note'        => $notePath,
            'created_by'    => fake()->randomElement([3, 4]),
            'updated_by'    => fake()->randomElement([3, 4]),
        ];
    }
}