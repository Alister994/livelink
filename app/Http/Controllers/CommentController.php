<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function __construct(
        protected CommentService $commentService
    ) {}

    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        $this->authorize('create', \App\Models\Comment::class);
        $comment = $this->commentService->create($request->user(), $post, $request->validated('body'));
        return response()->json([
            'message' => 'Comment added.',
            'comment' => [
                'id' => $comment->id,
                'body' => $comment->body,
                'user' => [
                    'id' => $comment->user->id,
                    'name' => $comment->user->name,
                    'avatar_url' => $comment->user->avatarUrl(),
                    'username' => $comment->user->username(),
                ],
                'created_at' => $comment->created_at->toIso8601String(),
            ],
            'comments_count' => $post->comments()->count(),
        ], 201);
    }
}
