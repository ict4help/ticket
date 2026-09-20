<?php

namespace App\Services;

use App\Models\Ticket;

class TicketFilterService
{
	//
	public function ticketFilter(array $filters)
	{
	    // $query = Ticket::query()->with(['assignedOwner', 'articles']);

	    // We use withCount('articles') to generates a single SQL subquery and returns directly: $ticket->articles_count
	    if (auth()->user()->isAdmin() || auth()->user()->isAgent()) {
	    	$query = Ticket::query()->with(['assignedOwner:id,name', 'createdBy:id,name',])->withCount('articles');
	    }elseif(auth()->user()->isUser()) {
	    	$query = Ticket::query()->mine()->with(['assignedOwner:id,name', 'createdBy:id,name',])->withCount('articles');
	    }

	    $query->when($filters['date_from'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '>=', $value);
	    });

	    $query->when($filters['date_to'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '<=', $value);
	    });

	    $query->when($filters['ticket_number'] ?? null, function ($q, $value) {
	        $q->where('ticket_number', $value);
	    });

	    $query->when($filters['department_id'] ?? null, function ($q, $value) {
	        $q->where('department_id', $value);
	    });

	    $query->when($filters['title'] ?? null, function ($q, $value) {
	        $q->where('title', 'like', "%{$value}%");
	    });

	    $query->when($filters['customer'] ?? null, function ($q, $value) {
	        $q->where('customer', 'like', "%{$value}%");
	    });

	    $query->when($filters['owner'] ?? null, function ($q, $value) {
	        $q->where('owner', $value);
	    });

	    $query->when($filters['status'] ?? null, function ($q, $value) {
	        $q->where('status', $value);
	    });

	    $query->when($filters['priority'] ?? null, function ($q, $value) {
	        $q->where('priority', $value);
	    });

	    $query->when($filters['created_by'] ?? null, function ($q, $value) {
	        $q->where('created_by', $value);
	    });

	    $query->when($filters['updated_by'] ?? null, function ($q, $value) {
	        $q->where('updated_by', $value);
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