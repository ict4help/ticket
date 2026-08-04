<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Models\ArticleNote;

class NoteFilterService
{
	//
	public function noteFilter(array $filters)
	{
	    // $query = ArticleNote::query()->with(['article']);
	    $query = ArticleNote::query()->with(['createdBy:id,name', 'updatedBy:id,name',]);

	    $query->when($filters['date_from'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '>=', $value);
	    });

	    $query->when($filters['date_to'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '<=', $value);
	    });

	    $query->when($filters['article_id'] ?? null, function ($q, $value) {
	        $q->where('article_id', $value);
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
	        $q->where('created_by', '=', $value);
	    });

	    $query->when($filters['updated_by'] ?? null, function ($q, $value) {
	        $q->where('updated_by', '=', $value);
	    });

		switch ($filters['deleted'] ?? 'active') {
		    default:
		        // doar active (implicit)
		        break;

		    case 'with':
		        $query->withTrashed();
		        break;

		    case 'only':
		        $query->onlyTrashed();
		        break;
		}

	    $query->latest();

	    $filterCheck = $filters;
	    
	    /*$hasFilters = collect($filters)->filter(function ($value) {
	        return $value !== null && $value !== '';
	    })->isNotEmpty();*/

	    // Avoid been slow
	    //We do not count the deleted_at as filter, only if is selected deleted = with or deleted = only
		if (($filterCheck['deleted'] ?? 'active') === 'active') {
		    unset($filterCheck['deleted']);
		}

		unset($filterCheck['model']);

		$hasFilters = collect($filterCheck)
		    ->filter(fn ($value) => filled($value))
		    ->isNotEmpty();

	    // If no filter then show only last 50 records
	    if (! $hasFilters) {
	        $query->limit(50);
	    }

	    return $query->get();
	}

}