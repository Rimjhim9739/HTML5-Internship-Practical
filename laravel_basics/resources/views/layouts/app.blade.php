<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Laravel Basics</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @vite('resources/js/app.js')
</head>
<body>

    @include('partials.navbar')

    <main class="container">
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Laravel Basics. Built with Laravel.</p>
    </footer>

</body>
</html>