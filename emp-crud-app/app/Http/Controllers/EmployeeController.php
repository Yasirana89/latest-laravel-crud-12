<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display paginated employee data with joined education and experience info.
     */
    public function index()
    {
        $employees = DB::table('employees')
            ->leftJoin('educations', 'employees.id', '=', 'educations.employee_id')
            ->leftJoin('experiences', 'employees.id', '=', 'experiences.employee_id')
            ->select(
                'employees.*',
                'educations.emp_degree',
                'experiences.companies',
                'experiences.years_of_experience',
                'experiences.skills'
            )
            ->orderBy('employees.id', 'desc')
            ->paginate(10);

        return response()->json($employees);
    }

    /**
     * Store a new employee with education and experience details.
     */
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

        DB::beginTransaction();

        try {
            // Insert into employees table
            $employeeId = Employee::insertData('employees', [
                'emp_name' => $validated['emp_name'],
                'emp_email' => $validated['emp_email'],
                'emp_salary' => $validated['emp_salary'],
                'emp_department' => $validated['emp_department'],
                'emp_age' => $validated['emp_age'],
                'emp_contact' => $validated['emp_contact'],
            ]);

            // Insert into educations table
            Employee::insertData('educations', [
                'employee_id' => $employeeId,
                'emp_degree' => $validated['emp_degree'],
            ]);

            // Insert into experiences table
            Employee::insertData('experiences', [
                'employee_id' => $employeeId,
                'companies' => $validated['companies'],
                'years_of_experience' => $validated['years_of_experience'],
                'skills' => $validated['skills'],
            ]);

            DB::commit();
            return response()->json(['message' => 'Employee created successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update an employee and related education & experience records.
     */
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

        DB::beginTransaction();

        try {
            // Update employees table
            Employee::updateData('employees', $id, [
                'emp_name' => $validated['emp_name'],
                'emp_email' => $validated['emp_email'],
                'emp_salary' => $validated['emp_salary'],
                'emp_department' => $validated['emp_department'],
                'emp_age' => $validated['emp_age'],
                'emp_contact' => $validated['emp_contact'],
            ]);

            // Update education
            Employee::updateDataByColumn('educations', 'employee_id', $id, [
                'emp_degree' => $validated['emp_degree'],
            ]);

            // Update experience
            Employee::updateDataByColumn('experiences', 'employee_id', $id, [
                'companies' => $validated['companies'],
                'years_of_experience' => $validated['years_of_experience'],
                'skills' => $validated['skills'],
            ]);

            DB::commit();
            return response()->json(['message' => 'Employee updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show a single employee with related tables.
     */
    public function show($id)
    {
        $employee = DB::table('employees')
            ->leftJoin('educations', 'employees.id', '=', 'educations.employee_id')
            ->leftJoin('experiences', 'employees.id', '=', 'experiences.employee_id')
            ->where('employees.id', $id)
            ->select(
                'employees.*',
                'educations.emp_degree',
                'experiences.companies',
                'experiences.years_of_experience',
                'experiences.skills'
            )
            ->first();

        return response()->json($employee);
    }

    /**
     * Delete an employee and related records.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            Employee::deleteDataByColumn('educations', 'employee_id', $id);
            Employee::deleteDataByColumn('experiences', 'employee_id', $id);
            Employee::deleteData('employees', $id);

            DB::commit();
            return response()->json(['message' => 'Employee deleted successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
