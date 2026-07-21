<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $languages = Language::latest()->paginate(10);
        return view('dashboard.languages.index', compact('languages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.languages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:250|string',
        ]);
        Language::create([
            'title' => $request->title,
        ]);
        flash()->success('تم اضافة بنجاح ');
        return redirect()->route('languages.index');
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
        $language = Language::find($id);
        return view('dashboard.languages.edit', compact('language'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|min:3|max:250|string',
        ]);
        $languages = Language::find($id);
        $languages->update([
            'title' => $request->title,
        ]);
        flash()->info('تم التعديل بنجاح ');
        return redirect()->route('languages.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $language = Language::find($id);
        $language->delete();
        flash()->warning('تم الحذف بنجاح');
        return redirect()->route('languages.index');
    }
}
