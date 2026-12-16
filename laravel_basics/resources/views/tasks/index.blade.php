@extends('layouts.app')

@section('title', 'Task Manager')

@section('content')
<div class="page-section">
    <h1>Task Manager</h1>
    <p>Manage and track all your tasks in one place.</p>

    <a href="{{ route('tasks.create') }}" class="btn">+ Create New Task</a>

    @if(session('success'))
        <div class="success-section">
            {{ session('success') }}
        </div>
    @endif

    @if($tasks->count())
        <div class="service-grid">
            @foreach($tasks as $task)
                <div class="service-card">
                    <h2>{{ $task->title }}</h2>
                    <p>{{ $task->description ?: 'No description provided.' }}</p>
                    <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
                    <p><strong>Due:</strong> {{ $task->due_date ? $task->due_date->format('d M Y') : 'Not set' }}</p>
                    <p><strong>Category:</strong> {{ $task->category?->name ?? 'Uncategorized' }}</p>

                    <a href="{{ route('tasks.show', $task) }}">View</a> |
                    <a href="{{ route('tasks.edit', $task) }}">Edit</a>

                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                          onsubmit="return confirm('Delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>

        {{ $tasks->links() }}
    @else
        <p>No tasks found. Create your first task!</p>
    @endif
</div>
@endsection
