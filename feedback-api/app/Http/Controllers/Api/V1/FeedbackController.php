<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Feedback\StoreFeedbackRequest;
use App\Http\Resources\FeedbackResource;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FeedbackController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'category' => ['nullable', 'in:bug,feature,improvement,other'],
            'page'     => ['nullable', 'integer', 'min:1'],
        ]);

        $query = Feedback::with('user')
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->where('category', $request->string('category'));
            })
            ->latest();

        $feedback = $query->paginate(10)->appends($request->only('category')); // keep category in next/prev links

        return FeedbackResource::collection($feedback);
    }

    public function store(StoreFeedbackRequest $request): FeedbackResource
    {
        $fb = Feedback::create([
            'user_id' => $request->user()->id,
            ...$request->validated()
        ]);
        return new FeedbackResource($fb->load('user'));
    }

    public function show(Feedback $feedback): FeedbackResource
    {
        $feedback->load('user');
        return new FeedbackResource($feedback);
    }
}
