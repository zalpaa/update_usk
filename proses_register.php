<?php
session_start();
include "koneksi.php";

$username = $_GET['username'];
$password = $_GET['password'];
$name = $_GET['name'];
$email = $_GET['email'];
$birth_date = $_GET['birth_date'];

$sql = "INSERT INTO user(username, password, name, email, birth_date)
        VALUES('$username', '$password', '$name', '$email', '$birth_date')";
$query = mysqli_query($koneksi, $sql);

if($query) {
    header("location:login.php?register=sukses");
    exit;
}else{
    header("location:register.php?register=gagal");
    exit;
}
?>