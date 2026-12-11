@extends('layouts.app')

@section('title', 'All Blog Posts')

@section('content')
    <h1>Blog Posts</h1>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <p><a href="{{ route('posts.create') }}">+ Create New Post</a></p>

    @forelse ($posts as $post)
        <article class="post-card">
            <h2>
                <a href="{{ route('posts.show', $post) }}">
                    {{ $post->title }}
                </a>
            </h2>

            <p>{{ Str::limit($post->body, 150) }}</p>

            <a href="{{ route('posts.edit', $post) }}">Edit</a>

            <form action="{{ route('posts.destroy', $post) }}"
                  method="POST"
                  style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Are you sure you want to delete this post?')">
                    Delete
                </button>
            </form>
        </article>
    @empty
        <p>No blog posts found. Create your first post!</p>
    @endforelse

    {{ $posts->links() }}
@endsection
