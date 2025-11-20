<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/js/app.js', 'resources/css/login.css'])
</head>
<body>
    <form id="login-form" method="POST" action="/login">
        @csrf
        <h1>LOGIN</h1>
        <input class="input" name="email" type="email" placeholder="Email">
        <input class="input" name="password" type="password" placeholder="Password">
        <input id="submit" type="submit">
        <a href="/register">
            <p>Don't have an account?</p>
        </a>
    </form>
</body>
</html>