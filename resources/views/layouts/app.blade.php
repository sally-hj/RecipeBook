<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sally’s Recipe Book</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
      
        <h1> <a href="/home"> 🏠 Sally’s Recipe Book</a></h1>
        <nav>
            @auth
                <!-- <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form> -->
                <a href="{{ route('logout') }}">Log out</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
            <a href="/about">About Us</a>
            <a href="/advices">Advices</a>
            
            <a href="{{ route('recommended.index') }}">Recommended Recipes</a>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
    <footer>
    <div class="S">
        <p>🥄Welcome to Sally’s World!🕮✨</p>
</div>
    </footer>
</body>
</html>
