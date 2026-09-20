<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Company;
use App\Models\Department;
use App\Models\Ticket;
use DB;
use Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        // $users = User::withTrashed()->get();
        $users = User::withTrashed()->get();
        $companies = Company::orderBy('name', 'asc')->get();
        $departments = Department::orderBy('name')->get();

        return view('user.index', compact('users', 'companies', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        $validator = Validator::make($request->all(), [
            'email' => ['string', 'lowercase', 'email', 'max:100', 'unique:' . User::class],
            'password' => ['required', 'string', 'min:6, max:20'],
            // 'password' => ['required', Password::defaults()],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        $user = new User;

        $user->name        = $request->input('name');
        $user->status      = $request->input('status');        
        $user->role        = $request->input('role');
        $user->company_id  = $request->input('company_id');
        $user->department_id  = $request->input('department_id');
        $user->created_by  = Auth::user()->id;
        $user->updated_by  = Auth::user()->id;

        if ($request->filled('email')) {
            $user->email = $request->input('email');
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        return redirect()->back()->with('success', __('Record saved!'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        $user = User::findOrFail($id);        

        if ($user->id == 1 || $user->role == 'Admin' || $user->id == 2) {
            abort(403, 'This user cannot be viewed.');
        }

        return view('user.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        $user = User::findOrFail($id);        

        if ($user->id == 1 || $user->role == 'Admin' || $user->id == 2) {
            abort(403, 'This user cannot be edited.');
        }

        return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        $user = User::findOrFail($id);

        if ($user->id == 1 || $user->id == 2) {
            return redirect()->back()->with('erroroops', __('The default accounts cannot be Edited!'));
        }

        if ($user->id === auth()->id() && request('role') !== 'Admin') {
            return back()->withErrors([
                'role' => 'You cannot remove your own Admin role.'
            ]);
        }

        if ($request->role === 'Admin' && $user->role !== 'Admin') {
            return back()->with('warning', 'Confirm admin promotion.');
        }

        if (
            $user->role === 'Admin' && request('role') !== 'Admin' && User::where('role', 'Admin')->count() === 1) {
            return back()->withErrors([
                'role' => 'At least one Admin must remain.'
            ]);
        }

        $request->validate([
            'email' => ['string', 'lowercase', 'email', 'max:100', Rule::unique('users', 'email')->ignore($id),],
            'password' => ['nullable', 'string', 'min:6, max:20'],
            // 'password' => ['required', Password::defaults()],
        ]);        

        $user->name = $request->name;
        $user->status = $request->status;
        $user->role = $request->role;        
        $user->company_id  = $request->company_id;
        $user->department_id  = $request->department_id;

        if ($request->filled('email')) {
            $user->email = $request->email;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->updated_by = Auth::id();

        $user->save();

        return redirect()->back()->with('success', __('Record updated!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        abort_unless(auth()->user()->isAdmin(), 403);

        $user = User::withTrashed()->findOrFail($id);        

        if ($user->id == 1 || $user->role == 'Admin' || $user->id == 2) {
            return redirect()->back()->with('error', 'The default accounts cannot be Deleted!');
        }else{
            $user->update(['status' => 'Inactive']);
            $user->delete(); //We use softdelete, so not real deletion
        }

        return redirect()->route('user.index')->with('success', 'Record deleted!');
    }

    /**
     * Delete all selected at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        if ($request->input('ids')) {
            $entries = User::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete(); //We use softdelete, so not real deletion
            }
        }
    }

    public function list(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        $query = User::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderByDesc('id')->get();

        return view('user.status', ['users' => $users, 'status' => $request->status]);
    }

    public function restore(User $user)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        
        if ($user->id == 2) {
            return redirect()->back()->with('error', 'The default account System cannot be Restored!');
        }
        
        $user->restore();

        $user->update([
            'status' => 'Active',
        ]);

        return back()->with('success', 'User restored.');
    }    
}
