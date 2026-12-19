@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="page-section">
    <h1>Edit Task</h1>
    <p>Update the details of your task.</p>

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

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        @include('tasks._form', ['buttonText' => 'Update Task'])
    </form>

    <a href="{{ route('tasks.index') }}" class="btn">Back to Tasks</a>
</div>
@endsection
