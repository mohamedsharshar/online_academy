<?php

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => null,
            'type' => 'multiple_choice',
            'question' => $this->faker->sentence(),
            'difficulty' => 'easy',
            'status' => 'active',
            'points' => 1,
            'sort_order' => 1,
        ];
    }
}
