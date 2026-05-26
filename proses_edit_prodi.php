<?php
session_start();
if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

$kd_prodi_lama = $_POST['kd_prodi_lama'];
$kd_prodi      = $_POST['kd_prodi'];
$nama_prodi    = $_POST['nama_prodi'];

if(empty($kd_prodi_lama) || empty($kd_prodi) || empty($nama_prodi)) {
    header("location: edit_prodi.php?kd_prodi=$kd_prodi_lama&p=Semua form wajib diisi!");
    exit();
}


if($kd_prodi != $kd_prodi_lama) {
    $cek = mysqli_query($koneksi, "SELECT * FROM prodi WHERE kd_prodi='$kd_prodi'");
    if(mysqli_num_rows($cek) > 0) {
        header("location: edit_prodi.php?kd_prodi=$kd_prodi_lama&p=Kode Prodi baru sudah digunakan!");
        exit();
    }
}

$query = mysqli_query($koneksi, "UPDATE prodi SET kd_prodi='$kd_prodi', nama_prodi='$nama_prodi' WHERE kd_prodi='$kd_prodi_lama'");

if($query){
    header("location: prodi.php?pesan=sukses_edit");
} else {
    header("location: prodi.php?pesan=gagal");
}
?>