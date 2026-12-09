
@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section class="page-section">
        <p class="tagline">GET IN TOUCH</p>

        <h1>Contact Us</h1>
        <p>Have a question? Send us a message.</p>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
            @csrf

            <label for="name">Name</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5"
                      required>{{ old('message') }}</textarea>

            <button type="submit" class="btn">Send Message</button>
        </form>
    </section>
@endsection
