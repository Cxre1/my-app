<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    @foreach ($errors->all() as $error)

        <p style="color: red">{{ $error }}</p>

    @endforeach

    <form method="POST" action="/login">

        @csrf

        <input type="email" name="email"

               placeholder="Email" required>

        <input type="password" name="password"

               placeholder="Password" required>

        <button type="submit">Login</button>

    </form>

    <p>Don't have an account?

        <a href="/register">Register</a>
</p>
</body>
</html>