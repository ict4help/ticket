<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Article;

class ArticleFilterService
{
	//
	public function articleFilter(array $filters)
	{	
		if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
	    	$query = Article::query()->with(['createdBy:id,name', 'ticket.assignedOwner:id,name',]);
	    }elseif(auth()->user()->isUser()) {
	    	$query = Article::query()->mine()->with(['createdBy:id,name', 'ticket.assignedOwner:id,name',]);
	    }

	    $query->when($filters['date_from'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '>=', $value);
	    });

	    $query->when($filters['date_to'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '<=', $value);
	    });

	    $query->when($filters['ticket_id'] ?? null, function ($q, $value) {
	        $q->where('ticket_id', $value);
	    });

	    $query->when($filters['id'] ?? null, function ($q, $value) {
	        $q->where('id', '=', $value);
	    });

	    $query->when($filters['ticket_number'] ?? null, function ($q, $value) {
	        $q->where('ticket_number', $value);
	    });

	    $query->when($filters['a_from'] ?? null, function ($q, $value) {
	        $q->where('a_from', 'like', "%{$value}%");
	    });

	    $query->when($filters['a_to'] ?? null, function ($q, $value) {
	        $q->where('a_to', 'like', "%{$value}%");
	    });

	    $query->when($filters['a_cc'] ?? null, function ($q, $value) {
	        $q->where('a_cc', 'like', "%{$value}%");
	    });

	    $query->when($filters['a_bcc'] ?? null, function ($q, $value) {
	        $q->where('a_bcc', 'like', "%{$value}%");
	    });

	    $query->when($filters['a_subject'] ?? null, function ($q, $value) {
	        $q->where('a_subject', 'like', "%{$value}%");
	    });

	    $query->when($filters['a_body'] ?? null, function ($q, $value) {
		    $ids = $this->searchInStorage($q, 'a_body', $value);
		    $q->whereIn('id', $ids);
		});

	    $query->when($filters['direction'] ?? null, function ($q, $value) {
	        $q->where('direction', $value);
	    });

	    $query->when($filters['message_id'] ?? null, function ($q, $value) {
	        $q->where('message_id', 'like', "%{$value}%");
	    });

	    $query->when($filters['in_reply_to'] ?? null, function ($q, $value) {
	        $q->where('in_reply_to', $value);
	    });

	    $query->when($filters['references'] ?? null, function ($q, $value) {
	        $q->where('references', 'like', "%{$value}%");
	    });

	    $query->when($filters['mail_date'] ?? null, function ($q, $value) {
	        $q->whereDate('mail_date', $value);
	    });

	    $query->when($filters['status'] ?? null, function ($q, $value) {
	        $q->where('status', $value);
	    });

	    $query->when($filters['created_by'] ?? null, function ($q, $value) {
	        $q->where('created_by', $value);
	    });

	    $query->when($filters['updated_by'] ?? null, function ($q, $value) {
	        $q->where('updated_by', $value);
	    });

		switch ($filters['deleted'] ?? 'active') {
		    default:
		        // only active (implicit)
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

	    // For debug
	    /*DB::enableQueryLog();
	    $articles = $query->limit(50)->get();
	    dd(DB::getQueryLog());
	    return $articles;*/

	    return $query->get();
	}

	protected function searchInStorage($query, string $column, string $text)
	{
	    $ids = [];

	    foreach ((clone $query)->select('id', $column)->cursor() as $row) {

	        if (!$row->$column) {
	            continue;
	        }

	        if (!Storage::disk('private')->exists($row->$column)) {
	            continue;
	        }

	        $content = strip_tags(Storage::disk('private')->get($row->$column));

	        if (stripos($content, $text) !== false) {
	            $ids[] = $row->id;
	        }

	    }

	    return $ids;
	}
}