<?php

namespace App\Listeners;

use App\Events\CommentCreated as CommentCreatedEvent;
use App\Notifications\CommentCreatedNotification;

class SendCommentCreatedNotification
{
    public function handle(CommentCreatedEvent $event): void
    {
        $comment = $event->comment;
        $postOwner = $comment->post->user;
        if ($postOwner->id !== $comment->user_id) {
            $postOwner->notify(new CommentCreatedNotification($comment));
        }
    }
}
