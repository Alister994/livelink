<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();
        $user = User::query()->where('google_id', $googleUser->getId())->first();
        if (!$user) {
            $user = User::query()->where('email', $googleUser->getEmail())->first();
            if ($user) {
                $user->update(['google_id' => $googleUser->getId(), 'avatar' => $googleUser->getAvatar() ? null : $user->avatar]);
                if ($googleUser->getAvatar()) {
                    // Optionally store avatar URL or download to storage
                    $user->update(['avatar' => null]); // Google avatar we can store URL in profile or fetch later
                }
            } else {
                $user = User::query()->create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => \Hash::make(\Str::random(32)),
                    'email_verified_at' => now(),
                ]);
                $username = \Str::slug($googleUser->getNickname() ?? \Str::before($googleUser->getEmail(), '@'));
                if (Profile::where('username', $username)->exists()) {
                    $username = $username . '_' . $user->id;
                }
                $user->profile()->create(['username' => $username]);
            }
        }
        Auth::login($user, true);
        return redirect()->intended(route('dashboard'));
    }
}
