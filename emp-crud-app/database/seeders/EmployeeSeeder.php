<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            Employee::factory(10)->create()->each(function ($emp) {
            DB::table('educations')->insert([
                'employee_id' => $emp->id,
                'emp_degree' => fake()->randomElement(['BS', 'MS', 'PhD']),
            ]);

            DB::table('experiences')->insert([
                'employee_id' => $emp->id,
                'companies' => fake()->company,
                'years_of_experience' => fake()->numberBetween(1, 10),
                'skills' => implode(',', fake()->words(3)),
            ]);
        });
    }
}
