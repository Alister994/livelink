<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\UserFollowedNotification;

class FollowService
{
    public function follow(User $follower, User $following): void
    {
        if ($follower->id === $following->id) {
            return;
        }
        if (!$follower->isFollowing($following)) {
            $follower->following()->attach($following->id);
            $following->notify(new UserFollowedNotification($follower));
        }
    }

    public function unfollow(User $follower, User $following): void
    {
        $follower->following()->detach($following->id);
    }
}
