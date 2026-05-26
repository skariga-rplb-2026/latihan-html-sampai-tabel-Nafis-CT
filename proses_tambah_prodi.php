<?php
session_start();
if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

$kd_prodi   = $_POST['kd_prodi'];
$nama_prodi = $_POST['nama_prodi'];

if(empty($kd_prodi) || empty($nama_prodi)) {
    header("location: tambah_prodi.php?p=Semua form wajib diisi!");
    exit();
}

// Cek apakah kode prodi sudah terdaftar sebelumnya (untuk menghindari duplikasi primary key)
$cek = mysqli_query($koneksi, "SELECT * FROM prodi WHERE kd_prodi='$kd_prodi'");
if(mysqli_num_rows($cek) > 0) {
    header("location: tambah_prodi.php?p=Kode Prodi sudah digunakan oleh program studi lain!");
    exit();
}

$query = mysqli_query($koneksi, "INSERT INTO prodi (kd_prodi, nama_prodi) VALUES ('$kd_prodi', '$nama_prodi')");

if($query){
    header("location: prodi.php?pesan=sukses_tambah");
} else {
    header("location: prodi.php?pesan=gagal");
}
?>