<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function index()
    {
        return view('dashboard');
    }
    function experiences()
    {
        return view('experiences');
    }

    function educations()
    {
        return view('educations');
    }

    function skills()
    {
        return view('skills');
    }

    function languages()
    {
        return view('languages');
    }

    function projects()
    {
        return view('projects');
    }

    function messages()
    {
        return view('messages');
    }
    function settings()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('dashboard.settings', compact('settings'));
    }
    function settings_data(Request $request)
    {
        // dd($request->all());
        $settings = $request->except('_token', '_method');
        foreach ($settings as $key => $value) {
            Setting::updateOrCreate([
                'key' => $key
            ], [
                'value' => $value
            ]);
        }
        flash()->success('تم التحديث بنجاح');
        return redirect()->route('dashboard');

    }
}
