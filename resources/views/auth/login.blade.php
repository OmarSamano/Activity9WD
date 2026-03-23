<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

    <h2>Account Login</h2>

    @if($errors->any())
    <div style="color: red;">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <label for="email">Email Address:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

</body>

</html>