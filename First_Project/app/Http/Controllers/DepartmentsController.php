<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments=Department::all();
        return view("departments.list",compact(['departments']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("departments.add");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name"    => "required|string|min:3|max:100"
        ]);
        Department::create($request->all());
        return redirect()->route("departments.index");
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
        $department=Department::find($id);
        return view("departments.edit",compact(['department']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name"    => "required|string|min:3|max:100"
        ]);
        $department=Department::find($id);
        $department->update($request->all());
        return redirect()->route("departments.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Department::find($id)->delete();
        return redirect()->route("departments.index");
    }
}
