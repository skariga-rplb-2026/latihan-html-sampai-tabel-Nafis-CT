<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Program Studi</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <?php include "navigasi.php"; ?>

    <div id="main">
        <div class="container">
            <h2>Tambah Program Studi Baru</h2>
            <hr><br>

            <?php 
            if(isset($_GET['p'])){
                echo "<div style='background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>" . htmlspecialchars($_GET['p']) . "</div>";
            }
            ?>

            <form action="proses_tambah_prodi.php" method="POST">
                <label>Kode Prodi</label>
                <input type="text" name="kd_prodi" placeholder="Masukkan Kode Prodi (Contoh: KA, MI, TI)" required>
                <br><br>

                <label>Nama Program Studi</label>
                <input type="text" name="nama_prodi" placeholder="Masukkan Nama Program Studi" required>
                <br><br>

                <button type="submit" class="submit">SIMPAN</button>
                <a href="prodi.php" class="batal" style="text-decoration: none; display: inline-block; vertical-align: middle;">BATAL</a>
            </form>
        </div>
    </div>

</body>
</html>