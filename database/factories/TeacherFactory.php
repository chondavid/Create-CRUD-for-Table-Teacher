<?php

namespace Database\Factories;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Teacher::class;


    public function definition()
    {
    return [
    'full_name' => $this->faker->name,
    'gender' => $this->faker->randomElement(['male', 'female']),
    'degree' => $this->faker->randomElement(['Bachelor', 'Master', 'PhD']),
    'tel' => $this->faker->phoneNumber,
    ];
    }
}
