<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
    header("location: index.php?p=Silakan login terlebih dahulu!");
    exit();
}
include "koneksi.php";

if(!isset($_GET['id'])){
    header("location: mahasiswa.php");
    exit();
}

$id = $_GET['id'];
$query_mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_array($query_mhs);

if(!$data){
    header("location: mahasiswa.php?pesan=gagal");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <?php include "navigasi.php"; ?>

    <div id="main">
        <div class="container">
            <h2>Edit Data Mahasiswa</h2>
            <hr><br>

            <?php 
            if(isset($_GET['p'])){
                echo "<div style='background-color: #f44336; color: white; padding: 10px; margin-bottom: 15px; text-align: center;'>" . htmlspecialchars($_GET['p']) . "</div>";
            }
            ?>

           

            <form action="proses_edit.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <table>
                    <tr>
                        <td width="150">NPM</td>
                        <td width="10">:</td>
                        <td>
                            <input type="text" name="npm" required pattern="[0-9]+" maxlength="10" title="NPM hanya boleh diisi dengan angka (Maksimal 10 digit)" value="<?php echo $data['npm']; ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Nama Lengkap</td>
                        <td>:</td>
                        <td>
                            <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Kelas</td>
                        <td>:</td>
                        <td>
                            <input type="text" name="kelas" value="<?php echo $data['kelas']; ?>" required>
                        </td>
                    </tr>
                    <tr>
                         <td>Semester</td>
                        <td>:</td>
                        <td>
                           <input type="radio" name="semester" value="I" <?php if($data['semester'] == 'I') echo 'checked'; ?> required> I &nbsp;
                            <input type="radio" name="semester" value="II" <?php if($data['semester'] == 'II') echo 'checked'; ?>> II &nbsp;
                            <input type="radio" name="semester" value="III" <?php if($data['semester'] == 'III') echo 'checked'; ?>> III &nbsp;
                            <input type="radio" name="semester" value="IV" <?php if($data['semester'] == 'IV') echo 'checked'; ?>> IV &nbsp;
                            <input type="radio" name="semester" value="V" <?php if($data['semester'] == 'V') echo 'checked'; ?>> V &nbsp;
                             <input type="radio" name="semester" value="VI" <?php if($data['semester'] == 'VI') echo 'checked'; ?>> VI
                        </td>
                    </tr>
                    <tr>
                        <td>Program Studi</td>
                        <td>:</td>
                        <td>
                            <select name="kd_prodi" required style=" border: 2px solid #ccc; border-radius: 4px; background-color: white;">
                                <?php
                                $query_prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
                                while($prodi = mysqli_fetch_array($query_prodi)){
                                   
                                    $selected = ($prodi['kd_prodi'] == $data['kd_prodi']) ? "selected" : "";
                                    echo "<option value='".$prodi['kd_prodi']."' $selected>".$prodi['nama_prodi']."</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>:</td>
                        <td>
                            <input type="radio" name="jenis_kelamin" value="L" <?php echo ($data['jenis_kelamin']=='L')?'checked':''; ?> required> Laki-laki &nbsp;&nbsp;
                            <input type="radio" name="jenis_kelamin" value="P" <?php echo ($data['jenis_kelamin']=='P')?'checked':''; ?> required> Perempuan
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td>
                            <br>
                            <button type="submit" class="submit">UPDATE</button>
                            <a href="mahasiswa.php" class="batal" style="text-decoration: none; display: inline-block; vertical-align: middle;">BATAL</a>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>

</body>
</html>