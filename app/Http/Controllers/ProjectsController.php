<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectsController extends Controller
{/**
 * Display a listing of the resource.
 */
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('dashboard.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:250|string',
            'description' => 'min:3|max:350|string',
            'img' => 'required|image|mimes:jpg,jpeg,png,webp',
        ]);
        $path = $request->file('img')->store('upload', 'custom');
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'img' => $path,
        ]);
        flash()->success('تم اضافة بنجاح ');
        return redirect()->route('projects.index');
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
        $project = Project::find($id);
        return view('dashboard.projects.edit', compact('project'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|min:3|max:250|string',
            'description' => 'min:3|max:350|string',
            'img' => 'required|image|mimes:jpg,jpeg,png,webp',
        ]);
        $path = $request->file('img')->store('upload', 'custom');
        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'img' => $path,
        ]);
        flash()->success('تم التعديل بنجاح ');
        return redirect()->route('projects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::find($id);
        Storage::disk('custom')->delete($project->img);
        $project->delete();
        flash()->warning('تم الحذف بنجاح');
        return redirect()->route('projects.index');
    }
}
