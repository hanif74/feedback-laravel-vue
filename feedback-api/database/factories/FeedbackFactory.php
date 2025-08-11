<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Feedback>
 */
class FeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['bug', 'feature', 'improvement', 'other'];

        $paragraphs = [
            '**Expected:** ' . $this->faker->sentence(),
            '**Actual:** ' . $this->faker->sentence(),
            'Steps:',
            "1. {$this->faker->sentence()}",
            "2. {$this->faker->sentence()}",
            "3. {$this->faker->sentence()}",
            '',
            '```bash' . PHP_EOL . 'npm run build' . PHP_EOL . '```',
        ];

        return [
            'user_id' => User::factory(),
            'title' => ucfirst($this->faker->words(rand(3, 6), true)),
            'description' => implode(PHP_EOL, $paragraphs),
            'category' => $this->faker->randomElement($categories),
        ];
    }
}
