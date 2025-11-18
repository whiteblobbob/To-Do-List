<!DOCTYPE html>
<html lang="en">
<head></head>
<body>
    <form method="POST" action="/register">
        @csrf
        <input name="email" type="email">
        <input name="username">
        <input name="password" type="password">
        <input type="submit" value="Register">
    </form>
</body>
</html>