<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Teachers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teachers::all();
        return view('teachers.index',compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'teaid' => 'required',
            'teaname' => 'required',
            'major' => 'required',
            'telephone' => 'required',
        ]);

        Teachers::create($request->all());
        return redirect()->route('teachers.index');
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
    public function edit(Teachers $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teachers $teacher)
    {
        $request->validate([
            'teaid' => 'required',
            'teaname' => 'required',
            'major' => 'required',
            'telephone' => 'required',
        ]);

        $teacher->update($request->all());
        return redirect()->route('teachers.index')->with('success', 'อัปเดตข้อมูลครูสำเร็จ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teachers $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'ลบข้อมูลสำเร็จ');
    }
}