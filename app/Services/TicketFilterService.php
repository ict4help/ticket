<?php

namespace App\Services;

use App\Models\Ticket;

class TicketFilterService
{
	//
	public function tickets(array $filters)
	{
	    $query = Ticket::query()->with(['assignedOwner', 'articles']);

	    $query->when($filters['date_from'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '>=', $value);
	    });

	    $query->when($filters['date_to'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '<=', $value);
	    });

	    $query->when($filters['ticket_number'] ?? null, function ($q, $value) {
	        $q->where('ticket_number', 'like', "%{$value}%");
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