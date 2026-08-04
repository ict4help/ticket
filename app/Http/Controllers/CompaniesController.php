<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Ticket;
use DB;
use Auth;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);
        
        $companies = Company::orderBy('id', 'desc')->get();

        $companyActivites = Ticket::with('customerName')->latest('updated_at')->take(10)->get();

        return view('company.index', compact('companies', 'companyActivites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);
        
        $company = new Company;

        $company->name = $request->input('name');
        $company->created_by = Auth::id();
        $company->updated_by = Auth::id();

        $company->save();

        return redirect()->route('company.index')->with('success', __('Record saved')); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $company = Company::findOrFail($id);

        $company->name = $request->input('name');
        $company->updated_by = Auth::id();

        $company->save();

        return redirect()->route('company.index')->with('success', __('Record updated')); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);
        
        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $company = Company::findOrFail($id);
        }

        $company->delete(); //We use softdelete, so not real deletion

        return redirect()->route('company.index')->with('success', 'Record deleted!');
    }

    /**
     * Delete all selected at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        if ($request->input('ids')) {
            $entries = Company::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete(); //We use softdelete, so not real deletion
            }
        }
    }

    public function restore(Company $company)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $company->restore();

        return back()->with('success', 'Company restored.');
    }
}
