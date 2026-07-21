<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;

class EducationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $educations = Education::latest()->paginate(10);
        return view('dashboard.educations.index', compact('educations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.educations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'collage' => 'required|min:3|max:250|string',
            'degree' => 'string|required|min:2|max:250',
            'location' => 'string',
            'start_date' => 'required|date',
            'end_date' => "required|date|after:$request->start_date",
            'description' => 'string|max:350',

        ]);
        Education::create([
            'collage' => $request->collage,
            'degree' => $request->degree,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
        ]);

        flash()->success('تم اضافة بنجاح ');
        return redirect()->route('educations.index');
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
        $education = Education::find($id);
        return view('dashboard.educations.edit', compact('education'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'collage' => 'required|min:3|max:250|string',
            'degree' => 'string|required|min:2|max:250',
            'location' => 'string|required',
            'start_date' => 'required|date',
            'end_date' => "required|date|after:$request->start_date",
            'description' => 'string|max:350',
        ]);
        $educations = Education::find($id);
        $educations->update([
            'collage' => $request->collage,
            'degree' => $request->degree,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'description' => $request->description,
        ]);
        flash()->info('تم التعديل بنجاح ');
        return redirect()->route('educations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $education = Education::find($id);
        $education->delete();
        flash()->warning('تم الحذف بنجاح');
        return redirect()->route('educations.index');
    }
}
