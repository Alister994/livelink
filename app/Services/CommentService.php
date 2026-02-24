<?php

namespace App\Services;

use App\Events\CommentCreated;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class CommentService
{
    public function create(User $user, Post $post, string $body): Comment
    {
        $comment = $post->comments()->create([
            'user_id' => $user->id,
            'body' => $body,
        ]);
        $comment->load('user');
        event(new CommentCreated($comment));
        return $comment;
    }
}
