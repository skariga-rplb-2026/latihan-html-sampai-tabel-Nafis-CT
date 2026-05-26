<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");


if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

if(!isset($_GET['kd_prodi'])){
    header("location: prodi.php");
    exit();
}

$kd_prodi = $_GET['kd_prodi'];
$query_prodi = mysqli_query($koneksi, "SELECT * FROM prodi WHERE kd_prodi='$kd_prodi'");
$data = mysqli_fetch_array($query_prodi);

if(!$data){
    header("location: prodi.php?pesan=gagal");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Program Studi</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <?php include "navigasi.php"; ?>

    <div id="main">
        <div class="container">
            <h2>Edit Program Studi</h2>
            <hr><br>

            <?php 
            if(isset($_GET['p'])){
                echo "<div style='background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>" . htmlspecialchars($_GET['p']) . "</div>";
            }
            ?>

            <form action="proses_edit_prodi.php" method="POST">
                <input type="hidden" name="kd_prodi_lama" value="<?php echo $data['kd_prodi']; ?>">

                <label>Kode Prodi</label>
                <input type="text" name="kd_prodi" value="<?php echo $data['kd_prodi']; ?>" required>
                <br><br>

                <label>Nama Program Studi</label>
                <input type="text" name="nama_prodi" value="<?php echo $data['nama_prodi']; ?>" required>
                <br><br>

                <button type="submit" class="submit">UPDATE</button>
                <a href="prodi.php" class="batal" style="text-decoration: none; display: inline-block; vertical-align: middle;">BATAL</a>
            </form>
        </div>
    </div>

</body>
</html>