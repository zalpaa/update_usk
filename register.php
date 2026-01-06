<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <div class="card">
    <h3>Daftar Pengguna Baru</h3>
    <form action="proses_register.php" method="get">
        <label for="name">Nama lengkap : </label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Email : </label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="username">Username : </label>
        <input type="text" name="username" id="username" required><br><br>

        <label for="password">Password : </label>
        <input type="password" name="password" id="password" required><br><br>

        <label for="birth_date">Tanggal Lahir : </label> 
        <input type="date" name="birth_date" id="birth_date" required><br><br>

        <input type="submit" value="Register">  
        <div class="form-footer">
            <p>Sudah punya akun?<a href="login.php"> Login disini</a></p>
        </div>
    </form>
    </div>
</body>
</html>