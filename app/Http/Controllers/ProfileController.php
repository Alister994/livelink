<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected ProfileService $profileService
    ) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        $user->loadCount('followers', 'following');
        $user->load([
            'profile',
            'posts' => function ($q) {
                $q->withCount('likes', 'comments')->latest()->limit(20);
            },
        ]);
        return view('profile.show', ['user' => $user]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $this->profileService->updateProfile($request->user(), $request->validated());
        if ($request->hasFile('avatar')) {
            $this->profileService->updateAvatar($request->user(), $request->file('avatar'));
        }
        return redirect()->route('profile.show')->with('success', 'Profile updated.');
    }

    public function showUser(string $username): View|RedirectResponse
    {
        $profile = \App\Models\Profile::where('username', $username)->with('user')->firstOrFail();
        $user = $profile->user;
        $user->load('profile');
        $user->loadCount('followers', 'following');
        $user->setRelation('posts', $user->posts()->withCount('likes', 'comments')->latest()->limit(20)->get());
        $isFollowing = auth()->check() && auth()->user()->isFollowing($user);
        return view('profile.show-user', ['user' => $user, 'isFollowing' => $isFollowing]);
    }
}
