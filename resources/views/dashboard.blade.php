<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Activity 9</title>
</head>

<body>

    <nav>
        <a href="{{ url('/') }}">Landing Page</a> |

        @guest
        <a href="{{ url('/login') }}">Login</a> |
        <a href="{{ url('/register') }}">Register</a>
        @endguest

        @auth
        <a href="{{ url('/dashboard') }}">Dashboard</a> |
        <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
        @endauth
    </nav>
    <hr>

    <h1>Dashboard</h1>
    <p>Welcome! You are successfully logged in.</p>
    <p>This area is secure and only accessible to authenticated users.</p>

</body>

</html>