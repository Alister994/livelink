<?php

namespace App\Services;

use App\Events\LikeUpdated;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PostLikedNotification;
use Illuminate\Database\Eloquent\Model;

class LikeService
{
    public function toggle(User $user, Model $likeable): array
    {
        $like = $likeable->likes()->where('user_id', $user->id)->first();
        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $likeable->likes()->create(['user_id' => $user->id]);
            $liked = true;
            if ($likeable instanceof Post && $likeable->user_id !== $user->id) {
                $likeable->user->notify(new PostLikedNotification($user, $likeable));
            }
        }
        $count = $likeable->likes()->count();
        if ($likeable instanceof Post) {
            event(new LikeUpdated($likeable, $count));
        }
        return ['liked' => $liked, 'count' => $count];
    }

    public function hasLiked(User $user, Model $likeable): bool
    {
        return $likeable->likes()->where('user_id', $user->id)->exists();
    }
}
