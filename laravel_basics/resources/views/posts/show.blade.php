@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="post-card">
        <h1>{{ $post->title }}</h1>

        <p>{{ $post->body }}</p>

        <p>
            <small>Created: {{ $post->created_at->format('d M Y, h:i A') }}</small>
        </p>

        <a href="{{ route('posts.edit', $post) }}">Edit Post</a>

        <form action="{{ route('posts.destroy', $post) }}"
              method="POST"
              style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit"
                    onclick="return confirm('Are you sure you want to delete this post?')">
                Delete Post
            </button>
        </form>
    </article>

    <p><a href="{{ route('posts.index') }}">Back to All Posts</a></p>
@endsection
