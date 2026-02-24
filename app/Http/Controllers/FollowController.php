<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FollowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function __construct(
        protected FollowService $followService
    ) {}

    public function follow(Request $request, User $user): JsonResponse
    {
        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'Cannot follow yourself.'], 422);
        }
        $this->followService->follow($request->user(), $user);
        return response()->json(['message' => 'Following.', 'following' => true]);
    }

    public function unfollow(Request $request, User $user): JsonResponse
    {
        $this->followService->unfollow($request->user(), $user);
        return response()->json(['message' => 'Unfollowed.', 'following' => false]);
    }
}
