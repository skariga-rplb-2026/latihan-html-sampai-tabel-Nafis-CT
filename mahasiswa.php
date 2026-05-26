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
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <?php include "navigasi.php"; ?>

    <div id="main">
        <div class="container">
            <h2>Data Mahasiswa</h2>
            <hr><br>

            <?php
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "sukses_tambah"){
                    echo "<div style='background-color: #4CAF50; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Data Mahasiswa berhasil ditambahkan!</div>";
                } else if($_GET['pesan'] == "sukses_edit"){
                    echo "<div style='background-color: #2196F3; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Data Mahasiswa berhasil diperbarui!</div>";
                } else if($_GET['pesan'] == "sukses_hapus"){
                    echo "<div style='background-color: #ff9800; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Data Mahasiswa berhasil dihapus!</div>";
                } else if($_GET['pesan'] == "gagal"){
                    echo "<div style='background-color: #f44336; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Terjadi kesalahan! Operasi database gagal.</div>";
                }
            }
            ?>

            <form action="mahasiswa.php" method="GET" style="margin-bottom: 20px;">
                <input type="text" name="keyword" placeholder="Cari NPM, Nama, Prodi, Kelamin" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>" style="width: 250px; display: inline-block;">
                <button type="submit" class="submit" style="padding: 10px 15px; margin: 0;">Cari Data</button>
                <a href="mahasiswa.php" class="batal" style="padding: 10px 15px; margin: 0; text-decoration: none;">Reset</a>
               
            </form>

            <a href="tambah_mahasiswa.php" class="tambah">Tambah Data Baru</a>
            <br><br>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Semester</th>
                        <th>Program Studi</th>
                        <th>L/P</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                   
                    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
                    
                  
                    $sql = "SELECT mahasiswa.*, prodi.nama_prodi FROM mahasiswa LEFT JOIN prodi ON mahasiswa.kd_prodi = prodi.kd_prodi";
                    
                  
                    if ($keyword != "") {
                        $sql .= " WHERE mahasiswa.npm LIKE '%$keyword%' 
                                  OR mahasiswa.nama LIKE '%$keyword%' 
                                  OR prodi.nama_prodi LIKE '%$keyword%'
                                  OR mahasiswa.kd_prodi LIKE '%$keyword%'
                                  OR mahasiswa.kelas LIKE '%$keyword%'
                                  
                                  OR (mahasiswa.jenis_kelamin = 'L' AND 'laki-laki' LIKE '%$keyword%')
                                  OR (mahasiswa.jenis_kelamin = 'P' AND 'perempuan' LIKE '%$keyword%')
                                  
                                  ";
                    }
                    
                    $query = mysqli_query($koneksi, $sql);
                    
                    if (!$query) {
                        echo "<tr><td colspan='8'>Error Database: " . mysqli_error($koneksi) . "</td></tr>";
                    } else if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='8' style='text-align:center;'>Data tidak ditemukan.</td></tr>";
                    } else {
                        $no = 1;
                        while($data = mysqli_fetch_array($query)){
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['npm']; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td><?php echo $data['kelas']; ?></td>
                                <td><?php echo $data['semester']; ?></td>
                                <td><?php echo $data['nama_prodi'] ?? 'Tidak Diketahui'; ?></td>
                                <td><?php echo $data['jenis_kelamin']; ?></td>
                                <td>
                                    <a href="edit_mahasiswa.php?id=<?php echo $data['id']; ?>">Edit</a> | 
                                    <a href="hapus_mahasiswa.php?id=<?php echo $data['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus mahasiswa bernama <?php echo $data['nama']; ?>?');">Hapus</a>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>