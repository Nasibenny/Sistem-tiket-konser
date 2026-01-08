<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Tiket App')</title>
</head>
<body>

    <nav>
        <a href="/">Home</a>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="/admin/">Admin Dashboard</a>
            @endif
            <form method="POST" action="/logout">
                @csrf
                <button>Logout</button>
            </form>
        @else
            <a href="/login">Login</a>
        @endauth
    </nav>

    <hr>

    @yield('content')

</body>
</html>
