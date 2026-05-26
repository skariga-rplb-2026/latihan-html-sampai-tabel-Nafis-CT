<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

if(isset($_GET['id']) && !empty($_GET['id'])){
    $id = $_GET['id'];
    
    $query = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");
    
    if($query){
        header("location: mahasiswa.php?pesan=sukses_hapus");
    } else {
        header("location: mahasiswa.php?pesan=gagal");
    }
} else {
    header("location: mahasiswa.php");
}
?>