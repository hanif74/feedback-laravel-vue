<?php

namespace App\Services;

use App\Models\User;

class MentionService
{
    public function extractUserIds(string $markdown): array
    {
        preg_match_all('/@([A-Za-z0-9_]+)/', $markdown, $matches);
        $usernames = array_unique($matches[1] ?? []);
        if (empty($usernames)) return [];

        return User::whereIn('username', $usernames)->pluck('id')->all();
    }
}
