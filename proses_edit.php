<?php
session_start();
if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

$id            = $_POST['id'];
$npm           = $_POST['npm'];
$nama          = $_POST['nama'];
$kelas         = $_POST['kelas'];
$semester      = $_POST['semester'];
$kd_prodi      = $_POST['kd_prodi'];
$jenis_kelamin = $_POST['jenis_kelamin'];

// Validasi
if(empty($id) || empty($npm) || empty($nama) || empty($kelas) || empty($semester) || empty($kd_prodi) || empty($jenis_kelamin)) {
    header("location: edit_mahasiswa.php?id=$id&p=Field update tidak boleh ada yang kosong!");
    exit();
}

$query = mysqli_query($koneksi, "UPDATE mahasiswa SET 
                                 npm='$npm', 
                                 nama='$nama', 
                                 kelas='$kelas', 
                                 semester='$semester', 
                                 kd_prodi='$kd_prodi', 
                                 jenis_kelamin='$jenis_kelamin' 
                                 WHERE id='$id'");

if($query){
    header("location: mahasiswa.php?pesan=sukses_edit");
} else {
    header("location: mahasiswa.php?pesan=gagal");
}
?>