<?php
session_start();
include "koneksi.php";

$username = $_POST['user'];
$password = $_POST['pass'];
$password_md5 = md5($password);

// Validasi input tidak boleh kosong
if(empty($username) || empty($password)){
    header("location: index.php?p=Username dan Password wajib diisi!");
    exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$username' AND password='$password_md5'");

if($query && mysqli_num_rows($query) > 0){
    $_SESSION['login'] = true;
    $_SESSION['user'] = $username;
    header("location: home.php");
} else {
    header("location: index.php?p=Username atau Password salah!");
}
?>