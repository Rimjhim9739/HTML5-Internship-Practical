<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostCommentSeeder extends Seeder
{
    public function run(): void
    {
        $remainingPosts = max(0, 10 - Post::count());
        Post::factory()->count($remainingPosts)->create();

        $remainingComments = max(0, 10 - Comment::count());

        Post::query()
            ->inRandomOrder()
            ->take($remainingComments)
            ->get()
            ->each(function (Post $post) {
                Comment::factory()->for($post)->create();
            });
    }
}