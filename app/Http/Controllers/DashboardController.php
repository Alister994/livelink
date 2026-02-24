<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected PostService $postService
    ) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $posts = $this->postService->getTimeline($user, 15);
        $trending = $this->postService->getTrending(5);
        $postsJson = PostResource::collection($posts->getCollection())->toArray($request);
        return view('dashboard', [
            'posts' => $posts,
            'postsJson' => $postsJson,
            'nextPageUrl' => $posts->nextPageUrl(),
            'trending' => $trending,
        ]);
    }
}
