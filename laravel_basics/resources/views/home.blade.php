
@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <p class="tagline">WELCOME TO OUR WEBSITE</p>

        <h1>Build Better Websites with Laravel</h1>

        <p>
            Laravel makes web development simple, elegant and efficient.
            Explore our pages to learn more.
        </p>

        <a href="{{ route('about') }}" class="btn">Explore More</a>
    </section>
@endsection
