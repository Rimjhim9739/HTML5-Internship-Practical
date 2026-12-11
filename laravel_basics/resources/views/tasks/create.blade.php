@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
<div class="page-section">
    <h1>Create New Task</h1>
    <p>Add a new task to your task manager.</p>

    @if ($errors->any())
        <div class="error-box">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        @include('tasks._form', ['buttonText' => 'Create Task'])
    </form>

    <a href="{{ route('tasks.index') }}" class="btn">Back to Tasks</a>
</div>
@endsection
