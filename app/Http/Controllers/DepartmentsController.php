<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Ticket;
use DB;
use Auth;

class departmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);
        
        $departments = Department::orderBy('id', 'desc')->get();

        $departmentActivites = Ticket::with('customerName')->latest('updated_at')->take(10)->get();

        return view('department.index', compact('departments', 'departmentActivites'));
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
        
        $department = new Department;

        $department->name = $request->input('name');
        $department->email = $request->input('email');
        $department->created_by = Auth::id();
        $department->updated_by = Auth::id();

        $department->save();

        return redirect()->route('department.index')->with('success', __('Record saved')); 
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

        $department = Department::findOrFail($id);

        $department->name = $request->input('name');
        $department->email = $request->input('email');
        $department->updated_by = Auth::id();

        $department->save();

        return redirect()->route('department.index')->with('success', __('Record updated')); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);
        
        if (auth()->user()->isAdmin() OR auth()->user()->isAgent()) {
            $department = Department::findOrFail($id);
        }

        $department->delete(); //We use softdelete, so not real deletion

        return redirect()->route('department.index')->with('success', 'Record deleted!');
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
            $entries = Department::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete(); //We use softdelete, so not real deletion
            }
        }
    }

    public function restore(Department $department)
    {
        abort_unless(auth()->user()->isAdmin() OR auth()->user()->isAgent(), 403);

        $department->restore();

        return back()->with('success', 'department restored.');
    }
}
