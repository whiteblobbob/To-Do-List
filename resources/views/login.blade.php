<!DOCTYPE html>
<html lang="en">
<head></head>
<body>
    <form method="POST" action="/login">
        @csrf
        <input name="email" type="email">
        <input name="password" type="password">
        <input type="submit">
    </form>
</body>
</html>