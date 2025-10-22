<?php

namespace App\Http\Controllers;
use App\Models\Employee;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
      public function index(Request $request)
    {
        $employees = Employee::allEmployeesPaginated(10);
        return response()->json($employees);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'emp_name' => 'required|string|max:255',
            'emp_email' => 'required|email|unique:employees,emp_email',
            'emp_salary' => 'required|numeric',
            'emp_department' => 'required|string',
            'emp_age' => 'required|integer',
            'emp_contact' => 'required|string',
            'emp_degree' => 'required|string',
            'companies' => 'required|string',
            'years_of_experience' => 'required|integer',
            'skills' => 'required|string',
        ]);

        Employee::createFullEmployee($validated);

        return response()->json(['message' => 'Employee created successfully']);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'emp_name' => 'required|string|max:255',
            'emp_email' => 'required|email',
            'emp_salary' => 'required|numeric',
            'emp_department' => 'required|string',
            'emp_age' => 'required|integer',
            'emp_contact' => 'required|string',
            'emp_degree' => 'required|string',
            'companies' => 'required|string',
            'years_of_experience' => 'required|integer',
            'skills' => 'required|string',
        ]);

        Employee::updateFullEmployee($id, $validated);

        return response()->json(['message' => 'Employee updated successfully']);
    }

    public function destroy($id)
    {
        Employee::deleteFullEmployee($id);
        return response()->json(['message' => 'Employee deleted successfully']);
    }

    public function show($id)
    {
        $employee = Employee::getFullEmployee($id);
        return response()->json($employee);
    }
}
