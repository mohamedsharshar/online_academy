<?php

namespace Database\Factories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => \App\Models\Course::factory(),
            'lesson_id' => null,
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'duration' => $this->faker->randomElement([15, 30, 45, 60, null]),
            'passing_score' => 50,
            'quiz_status' => 'published',
        ];
    }
}
