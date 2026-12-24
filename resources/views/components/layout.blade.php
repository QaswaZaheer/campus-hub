
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Campus Hub' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="container nav-content">
            <a href="{{ route('home') }}" class="logo">Campus<span>Hub.</span></a>

            <nav>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>

            <a href="{{ route('contact') }}" class="nav-button">Join Us</a>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="footer">
        <p>© {{ date('Y') }} Campus Hub. All rights reserved.</p>
        <p>Connect. Learn. Grow.</p>
    </footer>

</body>
</html>
