<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();

        return response()->json([
            "data" => $doctors
        ], 200);
    }
    public function show($id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json([
                "message" => "Doctor not found"
            ], 404);
        }

        return response()->json([
            "data" => $doctor
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            "name"    => "required|string|min:3|max:100",
            "address" => "required|string|min:3|max:100",
            "age"     => "required|integer|min:30|max:100",
            "salary"  => "required|integer|min:0|max:60000",
            "gender"  => "required|string"
        ]);
        $doctor = Doctor::create($request->all());
        return response()->json([
            "message" => "Doctor added successfully",
            "data"    => $doctor
        ], 201);
    }
    public function destroy(string $id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json([
                "message" => "Doctor not found"
            ], 404);
        }

        $doctor->delete();

        return response()->json([
            "message" => "Doctor deleted successfully"
        ], 200);
    }
}
