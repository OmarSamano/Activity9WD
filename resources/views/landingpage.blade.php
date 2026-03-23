<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page - Activity 9</title>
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

    <h1>Welcome to our Secure System</h1>
    <p>This is the landing page. Please register or login to access the dashboard.</p>

</body>

</html>