<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php?pesan=logindulu");
    exit;
}

$id_user = $_SESSION['id_user'];

$sql = "SELECT todo.id_todo, todo.title, todo.description, todo.status,
               category.category
        FROM todo
        LEFT JOIN category ON todo.id_category = category.id_category
        WHERE todo.id_user = '$id_user'
        ORDER BY todo.id_todo DESC";

$query = mysqli_query($koneksi, $sql);

$sql2 = "SELECT * FROM category";
$query2 = mysqli_query($koneksi, $sql2);
?>

<!DOCTYPE html>
<html>
<body>
    <style>
        body {
            background-color: #fff;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
            /* font-family: Arial, Helvetica, sans-serif; */
        }
        a {
            text-decoration: none;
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
        .card {
            background: #b2e5ffff;
            width: 200px;
            padding: 15px;
            border-radius: 4px;
        }
        .action {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
        }
        .card-container {
            display: grid;
            gap: 50px;
            grid-template-columns: auto auto auto;
            justify-content: center;
            padding: 30px;
        }

    </style>

    <div class="navbar">
            <div class="logo">TodoList</div>
            <div class="menu">
            <a href="profil.php">Profil</a>
            <a href="logout.php">Logout</a>
            </div>
        </div>
        <br><br>
        <div class="bar">
            <select>
                <option>Semua Category</option>
                <?php while ($kategori = mysqli_fetch_assoc($query2)): ?>
                    <option><?= $kategori['category']; ?></option>
                <?php endwhile; ?>
            </select>
                <br><br>
                <a href="tambah.php" style="color: blue;">[+] Tambah Todo</a><br><br>
        </div>
<div class="card-container">
    <?php if (mysqli_num_rows($query) > 0): ?>
    <?php while ($todo = mysqli_fetch_assoc($query)): ?>
        <div class="card">
            <h3><?= $todo['title']; ?></h3>
        <p><?= $todo['description']; ?></p>
        <p><b>Kategori:</b> <?= $todo['category'] ?? 'Tidak ada'; ?></p>
        <p><b>Status:</b> <?= $todo['status']; ?></p>
        <div class="action">
            <a href="edit.php?id_todo=<?= $todo['id_todo'] ?>" style="color: blue;">Edit</a>
            <a href="hapus.php?id_todo=<?= $todo['id_todo'] ?>">Hapus</a>
        </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Belum ada todo.</p>
<?php endif; ?>

</div>
</body>
</html>