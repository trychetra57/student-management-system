<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $courses = ['Computer Science', 'Business Admin', 'Graphic Design', 'Mechanical Engineering', 'Nursing', 'Architecture'];
        
        return [
            'student_id' => '#STU-' . $this->faker->unique()->numberBetween(1000, 9999),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'course' => $this->faker->randomElement($courses),
            'enrollment_date' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'status' => $this->faker->randomElement(['Active', 'Active', 'Active', 'Pending', 'Inactive']),
        ];
    }
}
