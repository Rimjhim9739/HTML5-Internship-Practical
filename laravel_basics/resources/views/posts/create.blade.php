@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
    <h1>Create New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Post Title</label>
            <input type="text" id="title" name="title"
                   value="{{ old('title') }}">

            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="body">Post Content</label>
            <textarea id="body" name="body" rows="8">{{ old('body') }}</textarea>

            @error('body')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Publish Post</button>
    </form>

    <p><a href="{{ route('posts.index') }}">Back to Posts</a></p>
@endsection
