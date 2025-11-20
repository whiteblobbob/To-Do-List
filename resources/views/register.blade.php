<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/js/app.js', 'resources/css/login.css'])
</head>
<body>
    <form id="login-form" method="POST" action="/register">
        @csrf
        <h1>REGISTER</h1>
        <input class="input" name="email" type="email" placeholder="Email">
        <input class="input" name="username" placeholder="Username">
        <input class="input" name="password" type="password" placeholder="Password">
        <input id="submit" type="submit" value="Register">
        <a href="/login">
            <p>Already have an account?</p>
        </a>
    </form>
</body>
</html>