<?php
session_start();
if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

$npm           = $_POST['npm'];
$nama          = $_POST['nama'];
$kelas         = $_POST['kelas'];
$semester      = $_POST['semester'];
$kd_prodi      = $_POST['kd_prodi'];
$jenis_kelamin = $_POST['jenis_kelamin'];

// Validasi Sisi Server - Jika ada field yang kosong
if(empty($npm) || empty($nama) || empty($kelas) || empty($semester) || empty($kd_prodi) || empty($jenis_kelamin)) {
    header("location: tambah_mahasiswa.php?p=Semua form wajib diisi, tidak boleh ada yang kosong!");
    exit();
}

$query = mysqli_query($koneksi, "INSERT INTO mahasiswa (npm, nama, kelas, semester, kd_prodi, jenis_kelamin) 
                                 VALUES ('$npm', '$nama', '$kelas', '$semester', '$kd_prodi', '$jenis_kelamin')");

if($query){
    header("location: mahasiswa.php?pesan=sukses_tambah");
} else {
    header("location: mahasiswa.php?pesan=gagal");
}
?>