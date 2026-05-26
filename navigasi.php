<?php

if (isset($_SESSION['user']) && isset($koneksi)) {
    $username_aktif = $_SESSION['user'];
    
    
    $query_profil = mysqli_query($koneksi, "SELECT foto FROM pengguna WHERE username='$username_aktif'");
    $data_profil = mysqli_fetch_array($query_profil);


    if (empty($data_profil['foto']) || !file_exists("foto_profil/" . $data_profil['foto'])) {
        $url_foto = "avatar.png"; 
        
       
        if (!file_exists("avatar.png")) {
            $url_foto = "https://cdn-icons-png.flaticon.com/512/149/149071.png";
        }
    } else {
        $url_foto = "foto_profil/" . $data_profil['foto'];
    }
} else {
    $url_foto = "https://cdn-icons-png.flaticon.com/512/149/149071.png";
}
?>

<nav class="navbar">
    <span class="open-slide">
        <a href="#" onclick="openSlideMenu()">
            <svg width="30" height="30">
                <path d="M0,5 30,5" stroke="#fff" stroke-width="5"/>
                <path d="M0,14 30,14" stroke="#fff" stroke-width="5"/>
                <path d="M0,23 30,23" stroke="#fff" stroke-width="5"/>
            </svg>
        </a>
    </span>
    <ul class="navbar-nav">
        <li><a href="home.php">Home</a></li>
        <li><a href="mahasiswa.php">Mahasiswa</a></li>
        <li><a href="prodi.php">Prodi</a></li>
        <li><a href="profil.php">Profil</a></li> 
        <li class="logout">
            <a href="logout.php" style="display: flex; align-items: center; padding-top: 10px; padding-bottom: 10px;">
                <img src="<?php echo $url_foto; ?>" alt="User" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; margin-right: 10px; border: 2px solid #fff;">
                (<?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?>) Logout
            </a>
        </li>
    </ul>
</nav>

<div id="side-menu" class="side-nav">
    <a href="#" class="btn-close" onclick="closeSlideMenu()">&times;</a>
    
    <div style="text-align: center !important; padding: 20px 10px !important; border-bottom: 1px solid #555 !important; margin-bottom: 15px !important; display: block !important;">
        <img src="<?php echo $url_foto; ?>" alt="User" style="width: 80px !important; height: 80px !important; border-radius: 50% !important; object-fit: cover !important; border: 3px solid #fff !important; display: inline-block !important; margin-bottom: 10px !important; visibility: visible !important;">
        <div style="color: #ffffff !important; font-weight: bold !important; font-size: 16px !important; margin-top: 5px !important; display: block !important;">
            <?php echo htmlspecialchars($_SESSION['user'] ?? 'Pengguna'); ?>
        </div>
    </div>

    <a href="home.php">Home</a>
    <a href="profil.php">Profil</a>
    <a href="mahasiswa.php">Mahasiswa</a>
    <a href="prodi.php">Prodi</a>
    <a href="logout.php">Logout</a>
</div>