<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\UserAction;
use DB;
use Auth;

class UserActionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $useractions = UserAction::all();
        $useractions = UserAction::orderBy('id', 'desc')->get();

        return view('useraction.index', compact('useractions'));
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
    }

    public function DeleteAll()
    {
        //
        if (Auth::user()->role == 'Admin') {
            DB::table('user_actions')->delete();
            return redirect()->back()->with('success', __('Records Deleted'));
        }else{        
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not SuperAdmin!'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $user_actions = UserAction::findOrFail($id);

        if (auth()->user()->isAdmin()) {
            $user_actions->delete();

            return redirect()->route('useraction.index')->with('success', __('Record Deleted'));
            
        }else{
            
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not Admin!'));            
        }        
    }

    /**
     * Delete all selected at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if ($request->input('ids')) {
            $entries = UserAction::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }

    public function changes(UserAction $userAction)
    {
        if (!$userAction->changes) {
            return response()->json([]);
        }

        if (!Storage::disk('private')->exists($userAction->changes)) {
            return response()->json([]);
        }

        return response()->json(
            json_decode(
                Storage::disk('private')->get($userAction->changes),
                true
            )
        );
    }
}
