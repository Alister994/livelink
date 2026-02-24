<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService
    ) {}

    public function index(Request $request): View
    {
        return view('posts.index');
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $this->authorize('create', \App\Models\Post::class);
        $post = $this->postService->create(
            $request->user(),
            $request->validated(),
            $request->file('images', [])
        );
        return response()->json([
            'message' => 'Post created.',
            'post' => (new PostResource($post->loadCount('likes', 'comments')))->toArray($request),
        ], 201);
    }

    public function timeline(Request $request): JsonResponse
    {
        $posts = $this->postService->getTimeline($request->user(), (int) $request->get('per_page', 15));
        return response()->json([
            'posts' => PostResource::collection($posts->getCollection())->toArray($request),
            'next_page_url' => $posts->nextPageUrl(),
        ]);
    }

    public function trending(): JsonResponse
    {
        $posts = $this->postService->getTrending(10);
        return response()->json(['posts' => PostResource::collection($posts)->toArray(request())]);
    }
}
