<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Models\ArticleNote;

class NoteFilterService
{
	//
	public function notes(array $filters)
	{
	    $query = ArticleNote::query()->with(['article']);

	    $query->when($filters['date_from'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '>=', $value);
	    });

	    $query->when($filters['date_to'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '<=', $value);
	    });

	    $query->when($filters['article_id'] ?? null, function ($q, $value) {
	        $q->where('article_id', 'like', "%{$value}%");
	    });

	    /*$query->when($filters['a_note'] ?? null, function ($q, $value) {
	        $q->where('a_note', 'like', "%{$value}%");
	    });*/
	    
	    $query->when($filters['a_note'] ?? null, function ($q, $value) {

		    $ids = [];

		    foreach ((clone $q)->select('id', 'a_note')->cursor() as $note) {

		        if (!$note->a_note) {
		            continue;
		        }

		        if (!Storage::disk('private')->exists($note->a_note)) {
		            continue;
		        }

		        $content = Storage::disk('private')->get($note->a_note);

		        if (stripos($content, $value) !== false) {
		            $ids[] = $note->id;
		        }
		    }

		    $q->whereIn('id', $ids);
		});

	    $query->when($filters['created_by'] ?? null, function ($q, $value) {
	        $q->whereDate('created_by', '<=', $value);
	    });

	    $query->when($filters['updated_by'] ?? null, function ($q, $value) {
	        $q->whereDate('updated_by', '<=', $value);
	    });

		switch ($filters['deleted'] ?? 'active') {
		    case 'with':
		        $query->withTrashed();
		        break;

		    case 'only':
		        $query->onlyTrashed();
		        break;

		    default:
		        // doar active (implicit)
		        break;
		}

	    $query->latest();

	    
	    $hasFilters = collect($filters)->filter(function ($value) {
	        return $value !== null && $value !== '';
	    })->isNotEmpty();

	    // If no filter then show only last 50 records
	    if (! $hasFilters) {
	        $query->limit(50);
	    }

	    return $query->get();
	}

}