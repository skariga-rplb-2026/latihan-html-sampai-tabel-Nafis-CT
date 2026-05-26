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
    <title>Data Program Studi</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="script.js"></script>
</head>
<body>

    <?php include "navigasi.php"; ?>

    <div id="main">
        <div class="container">
            <h2>Data Prodi</h2>
            
            <hr><br>
            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == "sukses_tambah") {
                    echo "<div style='background-color: #4CAF50; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Program Studi berhasil ditambahkan!</div>";
                } else if ($_GET['pesan'] == "sukses_edit") {
                    echo "<div style='background-color: #2196F3; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Program Studi berhasil diperbarui!</div>";
                } else if ($_GET['pesan'] == "sukses_hapus") {
                    echo "<div style='background-color: #ff9800; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Program Studi berhasil dihapus!</div>";
                } else if ($_GET['pesan'] == "gagal_terikat") {
                    echo "<div style='background-color: #f44336; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Gagal menghapus! Prodi ini masih digunakan oleh data mahasiswa.</div>";
                } else if ($_GET['pesan'] == "gagal") {
                    echo "<div style='background-color: #f44336; color: white; padding: 12px; margin-bottom: 15px; text-align: center; font-weight: bold;'>Terjadi kesalahan pada server database!</div>";
                }
            }
            ?>

            <form action="prodi.php" method="GET" style="margin-bottom: 20px;">
                <input type="text" name="keyword" placeholder="Cari Kode atau Nama Prodi" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>" style="width: 250px; display: inline-block;">
                <button type="submit" class="submit" style="padding: 10px 15px; margin: 0;">Cari Data</button>
                <a href="prodi.php" class="batal" style="padding: 10px 15px; margin: 0; text-decoration: none;">Reset</a>
              
            </form>

            <a href="tambah_prodi.php" class="tambah">Tambah Prodi Baru</a>
            <br><br>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Prodi</th>
                        <th>Nama Program Studi</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
                    
                    // Query dasar untuk tabel prodi
                    $sql = "SELECT * FROM prodi";
                    
                    if ($keyword != "") {
                        $sql .= " WHERE kd_prodi LIKE '%$keyword%' OR nama_prodi LIKE '%$keyword%'";
                    }
                    
                    $query = mysqli_query($koneksi, $sql);
                    
                    if (!$query) {
                        echo "<tr><td colspan='4'>Error Database: " . mysqli_error($koneksi) . "</td></tr>";
                    } else if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='4' style='text-align:center;'>Data prodi tidak ditemukan.</td></tr>";
                    } else {
                        $no = 1;
                        while($data = mysqli_fetch_array($query)){
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($data['kd_prodi']); ?></td>
                                <td><?php echo htmlspecialchars($data['nama_prodi']); ?></td>
                                <td>
                                    <a href="edit_prodi.php?kd_prodi=<?php echo $data['kd_prodi']; ?>">Edit</a> | 
                                    <a href="hapus_prodi.php?kd_prodi=<?php echo $data['kd_prodi']; ?>" onclick="return confirm('Hapus program studi <?php echo $data['nama_prodi']; ?>?');">Hapus</a>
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