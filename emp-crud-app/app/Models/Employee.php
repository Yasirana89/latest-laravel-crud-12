<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Employee extends Model
{
    use HasFactory;


    protected $fillable = [
        'emp_name', 'emp_email', 'emp_salary', 'emp_department', 'emp_age', 'emp_contact'
    ];

    public static function allEmployeesPaginated($perPage = 10)
    {
        return self::query()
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
            ->paginate($perPage);
    }

    public static function getFullEmployee($id)
    {
        return self::query()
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
    }

    public static function createFullEmployee(array $data)
    {
        $employee = self::create($data);

        DB::table('educations')->insert([
            'employee_id' => $employee->id,
            'emp_degree' => $data['emp_degree'],
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('experiences')->insert([
            'employee_id' => $employee->id,
            'companies' => $data['companies'],
            'years_of_experience' => $data['years_of_experience'],
            'skills' => $data['skills'],
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return $employee;
    }

    public static function updateFullEmployee(int $id, array $data)
    {
        $employee = self::findOrFail($id);
        $employee->update($data);

        DB::table('educations')->where('employee_id', $id)->update([
            'emp_degree' => $data['emp_degree'],
            'updated_at' => now(),
        ]);

        DB::table('experiences')->where('employee_id', $id)->update([
            'companies' => $data['companies'],
            'years_of_experience' => $data['years_of_experience'],
            'skills' => $data['skills'],
            'updated_at' => now(),
        ]);

        return $employee;
    }

    public static function deleteFullEmployee(int $id)
    {
        return self::findOrFail($id)->delete();
    }

}
