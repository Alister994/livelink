<?php

namespace App\Events;

use App\Models\Post;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PostCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Post $post
    ) {}

    public function broadcastOn(): array
    {
        $followerIds = $this->post->user->followers()->pluck('users.id');
        $channels = $followerIds->map(fn ($id) => new Channel('user.' . $id))->all();
        $channels[] = new Channel('user.' . $this->post->user_id);
        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'post.created';
    }

    public function broadcastWith(): array
    {
        $this->post->load(['user.profile', 'images']);
        return [
            'post' => [
                'id' => $this->post->id,
                'body' => $this->post->body,
                'user' => [
                    'id' => $this->post->user->id,
                    'name' => $this->post->user->name,
                    'avatar_url' => $this->post->user->avatarUrl(),
                    'username' => $this->post->user->username(),
                ],
                'images' => $this->post->images->map(fn ($img) => ['url' => $img->url(), 'id' => $img->id]),
                'created_at' => $this->post->created_at->toIso8601String(),
                'likes_count' => 0,
                'comments_count' => 0,
            ],
        ];
    }
}
