<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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

    <h2>Create a New Account</h2>

    @if($errors->any())
    <div style="color: red;">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ url('/register') }}">
        @csrf

        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name" required value="{{ old('name') }}"><br><br>

        <label for="email">Email Address:</label><br>
        <input type="email" id="email" name="email" required value="{{ old('email') }}"><br><br>

        <label for="password">Password (Minimum 8 characters):</label><br>
        <input type="password" id="password" name="password" minlength="8" required><br><br>

        <label for="password_confirmation">Confirm Password:</label><br>
        <input type="password" id="password_confirmation" name="password_confirmation" required><br><br>

        <button type="submit">Register</button>
    </form>

</body>

</html>