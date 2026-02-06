<?php

namespace Database\Factories;

use App\Models\Department;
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
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => Department::factory(),
            'position' => $this->faker->jobTitle(),
            'join_date' => $this->faker->date(),
            'basic_salary' => $this->faker->numberBetween(5000000, 20000000),
        ];
    }
}
