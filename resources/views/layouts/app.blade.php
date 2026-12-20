<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', 'Orchestra Instrument Tracker')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="container">
            <ul>
                <li><a href="{{ route('home') }}" class="brand">Orchestra Instrument Tracker</a></li>
            </ul>
            {{-- aria-current marks the part of the site you are in, and style.css underlines it. --}}
            <ul>
                <li><a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a></li>
                <li><a href="{{ route('instruments.index') }}" @if (request()->routeIs('instruments.*')) aria-current="page" @endif>Instruments</a></li>
                <li><a href="{{ route('sections.index') }}" @if (request()->routeIs('sections.*')) aria-current="page" @endif>Sections</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p class="notice notice-error" role="alert">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
