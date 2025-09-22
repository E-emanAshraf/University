<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Student;
use App\Models\Employee;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;

class CountController extends Controller
{
    public function count(){
        $doctors=Doctor::count();
        $students=Student::count();
        $employees=Employee::count();
        $courses=Course::count();
        $departments=Department::count();
        return view("welcome",compact('doctors','students','employees','courses','departments'));
    }
}
