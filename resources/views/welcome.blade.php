<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koloni Coffee - @yield('title', 'Beranda')</title>
    <link rel="stylesheet" href="{{ asset('css/pageutama.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @yield('styles')
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Koloni Coffee Logo">
            <h1>KOLONI</h1>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="#">Menu</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="#">Review</a></li>
            </ul>
        </nav>
        <div class="auth-buttons">
            @auth
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="btn">{{ Auth::user()->name }}</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn login">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn login">Log In</a>
                <a href="{{ route('register') }}" class="btn">Sign In</a>
            @endauth
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-left">
            <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Koloni Coffee Logo">
            </div>
            <div class="text-block">
                <p class="footer-title">KOLONI</p>
                <p class="footer-subtitle">CAFE LOUNGE POOL</p>
            </div>
        </div>
        <div class="footer-description">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur aliquid inventore beatae minima aperiam numquam ullam animi at, id alias iste debitis vel enim, ipsa soluta rem nemo non suscipit!
        </div>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
    </footer>

    @yield('scripts')
</body>
</html>