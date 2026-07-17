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

        $customerActivites = Ticket::with('customerName')->latest('updated_at')->take(10)->get();

        return view('customer.index', compact('customers', 'companies', 'customerActivites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $companies = Company::orderBy('name', 'desc')->get();

        return view('customer.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $customer = Customer::findOrFail($id);
        }else{
            $customer = Customer::mine()->findOrFail($id);
        }
        
        $companies = Company::orderBy('name', 'desc')->get();

        return view('customer.edit', compact('customer', 'companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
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
    }
}
