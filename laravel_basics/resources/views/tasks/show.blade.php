@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="page-section">
    <h1>{{ $task->title }}</h1>

    <p><strong>Description:</strong>
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <p><strong>Status:</strong>
        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
    </p>

    <p><strong>Due Date:</strong>
        {{ $task->due_date ? $task->due_date->format('d M Y') : 'Not set' }}
    </p>

    <p><strong>Category:</strong>
        {{ $task->category?->name ?? 'Uncategorized' }}
    </p>

    <p><strong>Created:</strong>
        {{ $task->created_at->format('d M Y, h:i A') }}
    </p>

    <a href="{{ route('tasks.edit', $task) }}" class="btn">Edit Task</a>
    <a href="{{ route('tasks.index') }}" class="btn">Back to Tasks</a>
</div>
@endsection
