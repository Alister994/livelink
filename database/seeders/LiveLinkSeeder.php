<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class LiveLinkSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(10)->create();
        foreach ($users as $user) {
            $user->profile()->create([
                'username' => \Str::slug(\Str::before($user->email, '@')) . '_' . $user->id,
                'bio' => fake()->optional(0.6)->sentence(10),
            ]);
        }

        foreach ($users->take(5) as $user) {
            $user->following()->attach($users->where('id', '!=', $user->id)->random(rand(2, 5))->pluck('id'));
        }

        $posts = collect();
        foreach (range(1, 30) as $_) {
            $posts->push(Post::factory()->create(['user_id' => $users->random()->id]));
        }

        foreach ($posts->take(20) as $post) {
            foreach (range(1, rand(0, 4)) as $_) {
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $users->random()->id,
                    'body' => fake()->sentence(rand(5, 15)),
                ]);
            }
        }

        foreach ($posts as $post) {
            $likers = $users->random(min(rand(0, 5), $users->count()));
            foreach ($likers as $u) {
                $post->likes()->firstOrCreate(['user_id' => $u->id]);
            }
        }
    }
}
