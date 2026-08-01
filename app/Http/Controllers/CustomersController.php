<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Company;
use App\Models\Ticket;
use DB;
use Auth;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $customers = Customer::orderBy('id', 'desc')->get();
        $companies = Company::orderBy('name', 'desc')->get();

        if (auth()->user()->isAdmin()) {
            $customerActivites = Ticket::with('customerName')->latest('updated_at')->take(10)->get();
        }
        elseif (auth()->user()->isAgent()) {
            $customerActivites = Ticket::owner()->with('customerName')->latest('updated_at')->take(10)->get();
        }
        elseif (auth()->user()->isUser()) {
            $customerActivites = Ticket::mine()->with('customerName')->latest('updated_at')->take(10)->get();
        }
        else{}        

        return view('customer.index', compact('customers', 'companies', 'customerActivites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $companies = Company::orderBy('name', 'desc')->get();

        return view('customer.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $customer = new Customer;

        $customer->name = $request->input('name');
        $customer->email = $request->input('email');
        $customer->company_id = $request->input('company_id');
        $customer->created_by = Auth::id();
        $customer->updated_by = Auth::id();

        $customer->save();

        return redirect()->route('customer.index')->with('success', __('Record saved')); 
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

        $customer = Customer::findOrFail($id);

        $customer->name = $request->input('name');
        $customer->email = $request->input('email');
        $customer->company_id = $request->input('company_id');
        $customer->updated_by = Auth::id();

        $customer->save();

        return redirect()->route('customer.index')->with('success', __('Record updated')); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $customer = Customer::findOrFail($id);
        }

        $customer->delete(); //We use softdelete, so not real deletion

        return redirect()->route('ticket.index')->with('success', 'Record deleted!');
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
            $entries = Customer::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete(); //We use softdelete, so not real deletion
            }
        }
    }

    public function restore(Customer $customer)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);
        
        $customer->update([
            'deleted_at' => null,
        ]);

        return back()->with('success', 'Customer restored.');
    }
}
