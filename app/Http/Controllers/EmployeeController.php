<?php

namespace App\Http\Controllers;

use App\Models\Employee;

use App\Models\Department;
use App\Models\Role;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::all();
        $roles = Role::all();
        return view('employees.create', compact('departments', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullname'      => 'required|string|max:255',
            'email'         => 'required|email|unique:employees,email',
            'phone_number'  => 'required|string|max:15',
            'address'       => 'nullable|string|max:255',
            'birth_date'    => 'required|date',
            'hire_date'     => 'required|date',
            'department_id' => 'required|exists:departments,id',
            'role_id'       => 'required|exists:roles,id',
            'status'        => 'required|string|in:active,inactive',
            'salary'        => 'required|numeric|min:0',
        ]);

        Employee::create($request->all());
        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }
}
