<!DOCTYPE html>

<html>

<head>

    <title>Register</title>

</head>

<body>

    <h1>Create Account</h1>

    @foreach ($errors->all() as $error)
    <p style="color: red">{{ $error }}</p>

    @endforeach

    <form method="POST" action="/register">

        @csrf

        <input type="text" name="name"

               placeholder="Name" required>

        <input type="email" name="email"

               placeholder="Email" required>

        <input type="password" name="password"

               placeholder="Password" required>

        <input type="password" name="password_confirmation"

               placeholder="Confirm Password" required>
               <button type="submit">Register</button>
</form>

<a href="/login">Login</a>
               </body>
</html>
