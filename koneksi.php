<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "yanuar_penilaiaan"; // Ubah ini jika nama database Anda berbeda

$koneksi = mysqli_connect($host, $username, $password);

if($koneksi){
    $pilih_db = mysqli_select_db($koneksi, $database);
    if(!$pilih_db){
        die("Database tidak ditemukan!");
    }
} else {
    die("Koneksi gagal!");
}

function koneksi() {
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "yanuar_penilaiaan";

    
    $koneksi = mysqli_connect($host, $username, $password, $database);
    if (!$koneksi) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
    return $koneksi;
}

?>