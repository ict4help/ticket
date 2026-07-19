<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;
use App\Models\Timezone;
use App\Models\User;
use DB;
use Auth;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ids = Setting::max('id');
        
        return redirect()->route('setting.edit', [$ids]);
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
        $setting = Setting::findOrFail($id);
        $timezones = Timezone::orderBy('zone', 'asc')->get();

        return view('setting.edit', compact('setting', 'timezones'));
    }

    public function update(Request $request, Setting $setting)
    {
        //
        $data = $request::only(['appname', 'appstatus', 'license', 'licenseserverpath', 'appemail', 'timezone', 'cronjobstatus', 'logoheight', 'logowidth', 'appversion', 'updated_by' => Auth::user()->id]);

        foreach ($data as $key => $value) {
            if ($setting->$key != $value) {
                $setting->$key = $value;
            }
        }

        $setting->save();

        return redirect()->back()->with('success', 'The record was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function toggleMaintenance(Request $request)
    {
        $setting = Setting::first();

        // Toggle maintenance mode
        $setting->appstatus = $setting->appstatus === 'Enabled' ? 'Disabled' : 'Enabled';
        $setting->save();

        return back()->with('success', 'Maintenance mode updated successfully!');
    }
}
