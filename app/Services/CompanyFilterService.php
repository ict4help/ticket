<?php

namespace App\Services;

use App\Models\Company;

class CompanyFilterService
{
	//
	public function companyFilter(array $filters)
	{
	    $query = Company::query()->with(['createdBy:id,name', 'updatedBy:id,name',]);

	    $query->when($filters['date_from'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '>=', $value);
	    });

	    $query->when($filters['date_to'] ?? null, function ($q, $value) {
	        $q->whereDate('created_at', '<=', $value);
	    });

	    $query->when($filters['name'] ?? null, function ($q, $value) {
	        $q->where('name', 'like', "%{$value}%");
	    });

	    $query->when($filters['created_by'] ?? null, function ($q, $value) {
	        $q->where('created_by', '<=', $value);
	    });

	    $query->when($filters['updated_by'] ?? null, function ($q, $value) {
	        $q->where('updated_by', '<=', $value);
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