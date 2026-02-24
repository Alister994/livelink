<?php

namespace App\Repositories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PostRepository
{
    public function getTimelineForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        $followingIds = $user->following()->pluck('users.id')->push($user->id);

        return Post::query()
            ->with([
                'user.profile',
                'images',
                'comments' => function ($q) {
                    $q->with('user')->latest()->limit(3);
                },
            ])
            ->withCount('likes', 'comments')
            ->whereIn('user_id', $followingIds)
            ->latest()
            ->paginate($perPage);
    }

    public function getTrending(int $limit = 10): Collection
    {
        return Post::query()
            ->with(['user.profile', 'images'])
            ->withCount('likes')
            ->orderByDesc('likes_count')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function findWithRelations(int $id): ?Post
    {
        return Post::with(['user.profile', 'images', 'comments.user', 'likes'])
            ->withCount('likes', 'comments')
            ->find($id);
    }

    public function create(User $user, array $data): Post
    {
        return $user->posts()->create($data);
    }
}
