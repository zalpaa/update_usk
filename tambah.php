<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php?pesan=logindulu");
    exit;
}

$sql = "SELECT * FROM category";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Todo</title>
</head>
<body>
    <style>
        body {
            background-color: #fff;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* font-family: Arial, Helvetica, sans-serif; */
        }
        .navbar {

            background: #2b4184ff;
            color: white;
            padding: 13px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo {
            font-size: 20px;
            font-weight: bold;
        }
        .navbar .menu a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-size: 14px;
        }
        .navbar .menu a:hover {
            text-decoration: underline;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh-60px);
        }
        .card {
            background: #fff;
            width: 420px;
            padding: 25px;
            border-radius: 6px;
        }
        .card h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .card label {
            font-size: 14px;
            display: block;
            margin-top: 10px;
        }
        .card input, .card textarea, .card select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        . .card textarea {
            resize: none;
            height: 80px;
        }
        *, *::before, *::after {
        box-sizing: border-box;
        }
    </style>

    <div class="navbar">
        <div class="logo">TodoList</div>
        <div class="menu">
        <a href="profil.php">Profil</a>
        <a href="logout.php">Logout</a>
        </div>
    </div>

<div class="container">
    <div class="card">
        <h2>Tambah Tugas</h2>

        <form action="proses_tambah.php" method="post">

            <label>Judul : </label>
            <input type="text" name="title" required>

            <label>Deskripsi : </label>
            <textarea name="description" required></textarea>

            <label>Kategori : </label>
            <select name="id_category" required>
                <option value="">Pilih Kategori : </option>
                <?php while ($kategori = mysqli_fetch_assoc($query)): ?>
                    <option value="<?= $kategori['id_category']; ?>">
                        <?= $kategori['category']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Status : </label>
            <select name="status" required>
                <option value="pending">Pending</option>
                <option value="done">Done</option>
            </select><br><br>
            <button type="submit" name="submit">Tambah</button>
        </form>
    </div>
</div>
</body>
</html>