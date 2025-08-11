<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Feedback;
use App\Services\MentionService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index(Feedback $feedback): AnonymousResourceCollection
    {
        $comments = $feedback->comments()->with(['user', 'mentions'])->latest()->paginate(10);
        return CommentResource::collection($comments);
    }

    public function store(StoreCommentRequest $request, Feedback $feedback, MentionService $mentions): CommentResource
    {
        $comment = $feedback->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $request->validated()['content'],
        ]);

        $ids = $mentions->extractUserIds($comment->content);

        if ($ids) {
            $comment->mentions()->sync($ids);
        }

        return new CommentResource($comment->load(['user', 'mentions']));
    }

    public function destroy(Feedback $feedback, Comment $comment): Response
    {
        if ($comment->feedback_id !== $feedback->id) {
            abort(404);
        }

        Gate::authorize('delete', $comment);

        $comment->delete();

        return response()->noContent(); // 204
    }
}
