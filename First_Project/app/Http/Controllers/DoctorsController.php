<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors=Doctor::all();
        return view("doctors.list",compact(['doctors']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("doctors.add");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name"    => "required|string|min:3|max:100",
            "address" => "required|string|min:3|max:100",
            "age"     => "required|integer|min:30|max:100",
            "salary"  =>"required|integer|min:0|max:60000",
            "gender"  => "required|string"
        ]);
        Doctor::create($request->all());
        return redirect()->route("doctors.index");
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
        $doctor=Doctor::find($id);
        return view("doctors.edit",compact(['doctor']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name"    => "required|string|min:3|max:100",
            "address" => "required|string|min:3|max:100",
            "age"     => "required|integer|min:30|max:100",
            "salary"  =>"required|integer|min:0|max:60000",
            "gender"  => "required|string"
        ]);
        $doctor=Doctor::find($id);
        $doctor->update($request->all());
        return redirect()->route("doctors.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Doctor::find($id)->delete();
        return redirect()->route("doctors.index");
    }
}
