<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Orchestra Instrument Tracker')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>Orchestra Instrument Tracker</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('instruments.index') }}">Instruments</a></li>
                <li><a href="{{ route('instruments.show', 1) }}">Instrument 1</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>
