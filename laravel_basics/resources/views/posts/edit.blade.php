@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Post Title</label>
            <input type="text" id="title" name="title"
                   value="{{ old('title', $post->title) }}">

            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="body">Post Content</label>
            <textarea id="body" name="body" rows="8">{{ old('body', $post->body) }}</textarea>

            @error('body')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Update Post</button>
    </form>

    <p><a href="{{ route('posts.index') }}">Cancel</a></p>
@endsection
