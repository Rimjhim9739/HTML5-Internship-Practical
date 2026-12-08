
@extends('layouts.app')

@section('title', 'Message Sent')

@section('content')
    <section class="page-section success-section">
        <p class="tagline">SUCCESS</p>

        <h1>Thank You, {{ $name }}!</h1>

        <p>Your message has been submitted successfully.</p>

        <a href="{{ route('home') }}" class="btn">Back to Home</a>
    </section>
@endsection
