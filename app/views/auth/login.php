<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="/sepak_bola/app/views/assets/css/auth.css">
</head>
<body>
    <h1>Login</h1>
    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="index.php?controller=auth&action=register">Daftar di sini</a>.</p>
</body>
</html>
