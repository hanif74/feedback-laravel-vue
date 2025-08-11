<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Test Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // More demo users
        $users = User::factory(15)->create();

        // Create feedbacks authored by random users (including admin)
        $allUsers = $users->concat([$admin]);
        $feedbacks = Feedback::factory(20)
            ->state(function () use ($allUsers) {
                return ['user_id' => Arr::random($allUsers->pluck('id')->all())];
            })
            ->create();

        // Create comments for each feedback by random users
        foreach ($feedbacks as $fb) {
            $count = rand(0, 6);
            if ($count === 0) continue;

            $comments = Comment::factory($count)
                ->state(function () use ($fb, $allUsers) {
                    return [
                        'feedback_id' => $fb->id,
                        'user_id' => Arr::random($allUsers->pluck('id')->all()),
                    ];
                })
                ->create();

            // We’ll search for @username tokens and link them to actual users.
            foreach ($comments as $comment) {
                preg_match_all('/@([A-Za-z0-9_]+)/', $comment->content, $m);
                $usernames = array_unique($m[1] ?? []);
                if (empty($usernames)) continue;

                $mentionedIds = User::whereIn('username', $usernames)->pluck('id')->all();
                if (!empty($mentionedIds) && method_exists($comment, 'mentions')) {
                    $comment->mentions()->syncWithoutDetaching($mentionedIds);
                }
            }
        }
    }
}
