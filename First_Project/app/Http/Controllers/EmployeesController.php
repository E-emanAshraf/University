<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeesController extends Controller
{
    public function index()
    {
        // Self join with alias
        $employees = Employee::leftJoin('employees as admins', 'employees.admin_id', '=', 'admins.id')
            ->select('employees.*', 'admins.name as admin_name')
            ->get();

        return view("employees.list", compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $admins = Employee::whereNull('admin_id')->get();
        return view("employees.add", compact('admins'));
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
            "gender"  => "required|string",
            "admin_id"  => "required|integer|exists:employees,id"
        ]);
        Employee::create($request->all());
        return redirect()->route("employees.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);

        // Get all admins except the current one
        $admins = Employee::whereNull('admin_id')->get();

        // Get admin name if exists
        $adm_name = Employee::where('id', $employee->admin_id)->value('name');

        return view("employees.edit", compact('employee', 'admins', 'adm_name'));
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
            "gender"  => "required|string",
            "admin_id"  => "required|integer|exists:employees,id"
        ]);
        $employee = Employee::findOrFail($id);
        $employee->update($request->all());
        return redirect()->route("employees.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Employee::findOrFail($id)->delete();
        return redirect()->route("employees.index");
    }
}
