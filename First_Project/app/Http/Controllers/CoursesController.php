<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Course;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses=Course::all();
        return view("courses.list",compact(['courses']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("courses.add");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name"    => "required|string|min:3|max:100",
            "cost"     => "required|integer|min:0|max:10000",
            "hours"  => "required|integer|min:0|max:5"
        ]);
        Course::create($request->all());
        return redirect()->route("courses.index");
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
        $course=Course::find($id);
        return view("courses.edit",compact(['course']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name"    => "required|string|min:3|max:100",
            "cost"     => "required|integer|min:0|max:10000",
            "hours"  => "required|integer|min:0|max:5"
        ]);
        $course=Course::find($id);
        $course->update($request->all());
        return redirect()->route("courses.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Course::find($id)->delete();
        return redirect()->route("courses.index");
    }
}
