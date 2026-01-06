<?php 
include "koneksi.php";

$id_todo = $_GET['id_todo'];

$sql = "SELECT * FROM todo WHERE id_todo = $id_todo";
$query = mysqli_query($koneksi, $sql);
$todo = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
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
    <div class="container">
        <div class="card">
             <h2>Edit Todo</h2>
    <form action="proses_edit.php"method="get">
        <input type="hidden" name="id_todo" value="<?= $todo['id_todo'] ?>">
        
        <label for="title">Judul Todo</label>
        <input type="text" name="title" id="title" value="<?= $todo['title'] ?>" required>

        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="3"><?= $todo['description'] ?></textarea>
        
        <p>
        <label for="">Kategori</label>
        <select name="id_category" required>
            <option value="">Pilih Kategori</option>
            <?php
            $kategori_query = mysqli_query($koneksi,"SELECT * FROM category");
            while($kategori = mysqli_fetch_assoc($kategori_query)){
                $selected = ($kategori['id_category']==$todo['id_category'])?'selected':'';
                echo "<option value='".$kategori['id_category']."'$selected>".$kategori['category']."</option>";
            }
            ?>
        </select>
            </p>

        <label>Status</label>
        <select name="status" required>
            <option value="pending" <?= ($todo['status']=='pending')?'selected': '' ?>>Pending</option>
            <option value="done" <?=($todo['status']=='done')?'selected': '' ?>>Done</option>
        </select><br><br>

        <input type="submit" value="Simpan" class="btn-save">
    </form>
    </div>
</div>
</body>
</html>