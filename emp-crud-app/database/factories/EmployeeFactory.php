<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'emp_name' => $this->faker->name,
            'emp_email' => $this->faker->unique()->safeEmail,
            'emp_salary' => $this->faker->randomFloat(2, 20000, 100000),
            'emp_department' => $this->faker->word,
            'emp_age' => $this->faker->numberBetween(22, 60),
            'emp_contact' => $this->faker->phoneNumber,
        ];
    }
}
