<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Week4Day4Test extends TestCase
{
    use RefreshDatabase;

    // Test 1: Homepage loads successfully
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    // Test 2: User registration works
    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Testing User',
            'phone' => '9876543210',
            'email' => 'testing@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'testing@example.com',
        ]);

        $this->assertAuthenticated();
    }

    // Test 3: User login works
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
    }

    // Test 4: Post can be created
    public function test_post_can_be_created(): void
    {
        $response = $this->post('/posts', [
            'title' => 'Testing Laravel',
            'body' => 'This is a test post for Laravel feature testing.',
        ]);

        $this->assertDatabaseHas('posts', [
            'title' => 'Testing Laravel',
        ]);

        $response->assertRedirect(route('posts.index'));
    }

    // Test 5: Post can be deleted
    public function test_post_can_be_deleted(): void
    {
        $post = Post::create([
            'title' => 'Post to Delete',
            'body' => 'This post will be deleted during testing.',
        ]);

        $response = $this->delete(route('posts.destroy', $post));

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);

        $response->assertRedirect(route('posts.index'));
    }
}
