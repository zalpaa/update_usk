<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <div class="card">
    <h3>Login</h3>
    <form action="proses_login.php" method="get">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" required><br><br>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" required><br><br>

        <input type="submit" value="Login">
        <p>Belum punya akun?<a href="register.php"> Silahkan Daftar</a></p> 
    </form>
    </div>  
</body>
</html>