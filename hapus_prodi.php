<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

if(isset($_GET['kd_prodi']) && !empty($_GET['kd_prodi'])){
    $kd_prodi = $_GET['kd_prodi'];
    
    // VALIDASI
    $cek_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE kd_prodi='$kd_prodi'");
    if(mysqli_num_rows($cek_mhs) > 0) {
        
        header("location: prodi.php?pesan=gagal_terikat");
        exit();
    }
    
    $query = mysqli_query($koneksi, "DELETE FROM prodi WHERE kd_prodi='$kd_prodi'");
    
    if($query){
        header("location: prodi.php?pesan=sukses_hapus");
    } else {
        header("location: prodi.php?pesan=gagal");
    }
} else {
    header("location: prodi.php");
}
?>