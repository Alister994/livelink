<?php

namespace App\Services;

use App\Events\PostCreated;
use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function __construct(
        protected PostRepository $postRepository
    ) {}

    public function create(User $user, array $data, array $images = []): Post
    {
        return DB::transaction(function () use ($user, $data, $images) {
            $post = $this->postRepository->create($user, ['body' => $data['body']]);
            foreach (array_values($images) as $order => $file) {
                if ($file instanceof UploadedFile) {
                    $path = $file->store('posts/' . $post->id, 'public');
                    $post->images()->create(['path' => $path, 'order' => $order]);
                }
            }
            $post->load(['user.profile', 'images']);
            event(new PostCreated($post));
            return $post;
        });
    }

    public function getTimeline(User $user, int $perPage = 15)
    {
        return $this->postRepository->getTimelineForUser($user, $perPage);
    }

    public function getTrending(int $limit = 10)
    {
        return $this->postRepository->getTrending($limit);
    }
}
