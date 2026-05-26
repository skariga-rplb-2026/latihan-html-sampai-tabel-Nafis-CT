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
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <?php include "navigasi.php"; ?>

    <div id="main">
        <div class="container">
            <h2>Tambah Data Mahasiswa</h2>
            <hr><br>

            <?php 
            if(isset($_GET['p'])){
                echo "<div style='background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>" . htmlspecialchars($_GET['p']) . "</div>";
            }
            ?>

            <form action="proses_tambah.php" method="POST">
                <table>
                    <tr>
                        <td width="150">NPM</td>
                        <td width="10">:</td>
                        <td>
                            <input type="text" name="npm" required pattern="[0-9]+" maxlength="10" title="NPM hanya boleh diisi dengan angka (Maksimal 10 digit)" placeholder="Masukkan NPM">
                        </td>
                    </tr>
                    <tr>
                        <td>Nama Lengkap</td>
                        <td>:</td>
                        <td>
                            <input type="text" name="nama" placeholder="Masukkan Nama Lengkap" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Kelas</td>
                        <td>:</td>
                        <td>
                            <input type="text" name="kelas" placeholder="Contoh: XI" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Semester</td>
                        <td>:</td>
                        <td>
                            <input type="radio" name="semester" value="I" required> I &nbsp;
                            <input type="radio" name="semester" value="II"> II &nbsp;
                            <input type="radio" name="semester" value="III"> III &nbsp;
                            <input type="radio" name="semester" value="IV"> IV &nbsp;
                            <input type="radio" name="semester" value="V"> V &nbsp;
                            <input type="radio" name="semester" value="VI"> VI
                        </td>
                    </tr>
                    <tr>
                        <td>Program Studi</td>
                        <td>:</td>
                        <td>
                            <select name="kd_prodi" required style="border: 2px solid #ccc; border-radius: 4px; background-color: white; ">
                                <option value="">-- Pilih Program Studi --</option>
                                <?php
                                $query_prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
                                while($prodi = mysqli_fetch_array($query_prodi)){
                                    echo "<option value='".$prodi['kd_prodi']."'>".$prodi['nama_prodi']."</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>:</td>
                        <td>
                            <input type="radio" name="jenis_kelamin" value="L" required> Laki-laki &nbsp;&nbsp;
                            <input type="radio" name="jenis_kelamin" value="P" required> Perempuan
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td>
                            <br>
                            <button type="submit" class="submit">SUBMIT</button>
                            <a href="mahasiswa.php" class="batal" style="text-decoration: none; display: inline-block;">BATAL</a>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>

</body>
</html>