<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => \Illuminate\Support\Str::uuid(),
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->slug(),
            'teacher_id' => \App\Models\User::factory()->create()->id,
            'status' => 'published',
        ];
    }
}
