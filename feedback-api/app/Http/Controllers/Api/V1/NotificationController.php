<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CommentMention;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $mentions = CommentMention::query()
            ->where('mentioned_user_id', $userId)
            ->with([
                'comment.user:id,name,username',
                'comment.feedback:id,title,category', // assumes comment->feedback relation exists
            ])
            ->latest('id')
            ->paginate(10);

        // Return a lean payload
        return $mentions->through(function (CommentMention $m) {
            return [
                'id' => $m->id,
                'read_at' => $m->read_at,
                'comment' => [
                    'id' => $m->comment->id,
                    'content' => $m->comment->content,
                    'created_at' => $m->comment->created_at,
                    'author' => [
                        'id' => $m->comment->user->id,
                        'name' => $m->comment->user->name,
                        'username' => $m->comment->user->username,
                    ],
                    'feedback' => [
                        'id' => $m->comment->feedback->id,
                        'title' => $m->comment->feedback->title,
                        'category' => $m->comment->feedback->category,
                    ],
                ],
            ];
        });
    }

    public function markRead(Request $request, CommentMention $notification): JsonResponse
    {
        abort_unless($notification->mentioned_user_id === $request->user()->id, 403);
        if (is_null($notification->read_at)) {
            $notification->update(['read_at' => now()]);
        }
        return response()->json(['status' => 'ok']);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        CommentMention::where('mentioned_user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['status' => 'ok']);
    }
}
