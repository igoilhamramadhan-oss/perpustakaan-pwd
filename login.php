<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="proses_login.php" method="post">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" maxlength="50" required autofocus>
        
        <br><br>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" maxlength="255" required>
        
        <br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>