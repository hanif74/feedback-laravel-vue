<?php

namespace Database\Factories;

use App\Models\Feedback;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $maybeMention = $this->faker->boolean(25) ? ' @' . $this->faker->userName() : '';

        $content = $this->faker->boolean(30)
            ? "**Note:** {$this->faker->sentence()}{$maybeMention}"
            : $this->faker->paragraph();


        return [
            'feedback_id' => Feedback::factory(),
            'user_id' => User::factory(),
            'content' => $content,
        ];
    }
}
