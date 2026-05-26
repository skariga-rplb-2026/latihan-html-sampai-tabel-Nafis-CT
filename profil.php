<?php
session_start();
if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

$username_aktif = $_SESSION['user']; 

if(isset($_POST['upload_foto'])){
    $nama_file = $_FILES['foto']['name'];
    $ukuran_file = $_FILES['foto']['size'];
    $tmp_name = $_FILES['foto']['tmp_name'];
    
    $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
    $x = explode('.', $nama_file);
    $ekstensi = strtolower(end($x));
    
    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
        if($ukuran_file < 2000000){ 
            $nama_foto_baru = $username_aktif . "_" . time() . "." . $ekstensi;
            $lokasi_simpan = "foto_profil/" . $nama_foto_baru;
            
            if(move_uploaded_file($tmp_name, $lokasi_simpan)){
                
                $query = mysqli_query($koneksi, "UPDATE pengguna SET foto='$nama_foto_baru' WHERE username='$username_aktif'");
                
                if($query){
                    header("location: profil.php?pesan=sukses");
                    exit();
                } else {
                    header("location: profil.php?pesan=gagal_db");
                    exit();
                }
            } else {
                header("location: profil.php?pesan=gagal_upload");
                exit();
            }
        } else {
            header("location: profil.php?pesan=ukuran_besar");
            exit();
        }
    } else {
        header("location: profil.php?pesan=ekstensi_salah");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil Pengguna</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <?php include "navigasi.php"; ?>

    <div id="main">
        <div class="container">
            <h2>Kustomisasi Profil</h2>
            <hr><br>

            <?php
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "sukses") echo "<div style='background-color: #4CAF50; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>Foto profil berhasil diperbarui!</div>";
                else if($_GET['pesan'] == "ukuran_besar") echo "<div style='background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>Ukuran file terlalu besar! Maksimal 2MB.</div>";
                else if($_GET['pesan'] == "ekstensi_salah") echo "<div style='background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>Ekstensi file hanya boleh JPG, JPEG, atau PNG.</div>";
                else echo "<div style='background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>Terjadi kesalahan saat mengupload atau memperbarui data database.</div>";
            }
            ?>

            <form action="profil.php" method="POST" enctype="multipart/form-data">
                <label>Pilih Foto Baru :</label><br><br>
                <input type="file" name="foto" required style="padding: 10px; border: 1px solid #ccc; width: 100%; box-sizing: border-box;">
               
                <br>
                <button type="submit" name="upload_foto" class="submit">Upload Foto</button>
            </form>
        </div>
    </div>

</body>
</html>