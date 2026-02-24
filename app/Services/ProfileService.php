<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function updateAvatar(User $user, UploadedFile $file): string
    {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        $path = $file->store('avatars', 'public');
        $user->update(['avatar' => $path]);
        return asset('storage/' . ltrim($path, '/'));
    }

    public function updateProfile(User $user, array $data): void
    {
        $user->update([
            'name' => $data['name'] ?? $user->name,
        ]);
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'username' => $data['username'] ?? $user->profile?->username ?? str_replace(' ', '_', $user->name),
                'bio' => $data['bio'] ?? $user->profile?->bio,
                'website' => $data['website'] ?? $user->profile?->website,
                'location' => $data['location'] ?? $user->profile?->location,
            ]
        );
    }
}
