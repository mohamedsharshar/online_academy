<?php

namespace Database\Factories;

use App\Models\QuizRetakeRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuizRetakeRequest>
 */
class QuizRetakeRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => \App\Models\Student::factory(),
            'quiz_id' => \App\Models\Quiz::factory(),
            'reason' => $this->faker->sentence(),
            'status' => 'pending',
        ];
    }
}
