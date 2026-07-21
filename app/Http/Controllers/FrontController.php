<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Language;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    function index()
    {
        return view('front.index');
    }
    function resume()
    {
        $experiences = Experience::all();
        $educations = Education::all();
        $skills = Skill::all();
        $languages = Language::all();
        return view('front.resume', compact('educations', 'experiences', 'languages', 'skills'));
    }

    function projects()
    {
        $projects = Project::all();
        return view('front.projects', compact('projects'));
    }

    function contact()
    {
        return view('front.contact');
    }
    function contact_data(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:250|string',
            'email' => 'email|required',
            'phone' => 'required|max:24',
            'message' => 'required|min:3|max:350',
        ]);
        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);

        flash()->success('تم ارسال بنجاح ');
        return redirect()->route('front.contact');
    }

}


