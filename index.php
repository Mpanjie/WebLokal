<?php
session_start();
include 'config.php';

// Ambil data konten utama (Header)
$query_utama = mysqli_query($conn, "SELECT * FROM konten WHERE id = 1 OR posisi = 'utama' LIMIT 1");
$konten = mysqli_fetch_assoc($query_utama);

// Fallback jika database kosong
if (!$konten) {
    $konten = [
        'judul' => 'Sourarts Museum',
        'deskripsi' => 'Deskripsi belum diatur oleh admin.',
        'gambar' => 'gradient.jpg'
    ];
}

// Ambil data untuk Art Grid (Gallery)
$query_gallery = mysqli_query($conn, "SELECT * FROM konten WHERE posisi = 'gallery' ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <title><?php echo htmlspecialchars($konten['judul']); ?></title>
</head>
<body>
    <header class="header" id="header">
        <nav class="nav">
            <a href="#" class="nav_logo">
                <?php if(isset($_SESSION['login'])): ?>
                    <span style="display: flex; justify-content: left; text-align: left;">Halo, <?= $_SESSION['username']; ?></span>
                <?php else: ?>
                    <i class="judul">Sourarts</i>
                <?php endif; ?>
            </a>

            <div class="nav_menu" id="nav-menu">
                <ul class="nav_list">
                    <li class="link_kata"><a href="#Galleri">Galleri</a></li>
                    <li class="link_kata"><a href="#new" class="nav_semua">News</a></li>
                    <li class="link_kata"><a href="#shop" class="nav_semua">Shop</a></li>
                    <li class="link_kata"><a href="#care" class="nav_semua">Profile</a></li>
                    <li class="link_kata"><a href="#contact" class="nav_semua">Artist</a></li>
                </ul>

                <div class="nav_close" id="nav-close">
                    <i class="ri-close-line"></i>
                </div>
            </div>

            <div class="nav_actions">
                <?php if(isset($_SESSION['login'])): ?>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="admin.php" title="Panel Admin" style="margin-right: 10px;"><i class="ri-settings-3-line"></i></a>
                    <?php endif; ?>
                    <a href="logout.php" title="Logout"><i class="ri-logout-box-r-line"></i></a>
                <?php else: ?>
                    <a href="login.php" title="Login"><i class="ri-user-line"></i></a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <div class="container">
        <div class="content">
            <div id="konten_1" class="konten">
                <h1 class="judul_awal"><?php echo htmlspecialchars($konten['judul']); ?></h1>
            </div>
            
            <div id="konten_2" class="konten">
                <div class="gambarpokoknya">
                    <img src="assets/img/TanganKiri.png" class="gambarKiri gambar">
                    <img src="assets/img/TanganKanan.png" class="gambarKanan gambar">
                    <img src="assets/img/<?php echo $konten['gambar']; ?>" class="gambarInti">
                </div>
            </div>

            <div id="konten_3" class="konten">
                <div class="section-split">
                    <div class="half left-half">
                        <div class="half-content">
                            <h2>All SORTS OF ART</h2>
                        </div>
                    </div>
                    <div class="half right-half">
                        <div class="half-content">
                            <div class="art-grid">
                                <?php 
                                $i = 1;
                                while($g = mysqli_fetch_assoc($query_gallery)): 
                                    // Logika untuk memberikan class variasi grid secara dinamis
                                    $class = "";
                                    if ($i % 5 == 1) $class = "large";
                                    elseif ($i % 5 == 3) $class = "tall";
                                    elseif ($i % 5 == 4) $class = "wide";
                                ?>
                                    <div class="art-item <?= $class ?>"> 
                                        <img src="assets/img/<?= $g['gambar']; ?>" alt="Art <?= $i; ?>"> 
                                    </div>
                                <?php 
                                    $i++;
                                endwhile; 
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="konten_4" class="konten">
                <div class="kontenIsi4">
                    <div class="katakata">
                        <p class="kataClass">ART COMMISSION</p>
                        <h1>Terms and Conditions</h1>
                        <ul class="kalimat">    
                            <li>Pembayaran menggunakan Bank, Qris</li>
                            <li>Pembayaran setengah sebelum di mulai</li>
                            <li>Tidak ada refund dan kembalian dari pembatalan</li>
                            <li>Lama waktu sekitar 1 hingga 2 minggu, tergantung jenis yang dibayar</li>
                            <li>Dikirim dari Gmail dalam format PNG</li>
                            <li>Jika kamu punya referensi bisa di berikan</li>
                        </ul>
                    </div>
                    <div class="gambar">
                        <img src="assets/img/gradient.jpg" class="gambar4">
                    </div>
                </div>
            </div>

            <div id="konten_5" class="konten">
                <div class="konten5">
                    <h1 class="detail">Detail</h1>
                    <h1 class="informasi">Information</h1>
                    <p class="subjudul"><?php echo nl2br(htmlspecialchars($konten['deskripsi'])); ?></p>
                    <div class="foto5"></div>
                </div>
            </div>

           <footer>
    <div class="containerFooter">

        <!-- Maps -->
        <div class="footer-maps">
            <iframe 
                src="https://maps.google.com/maps?q=Medan&t=&z=13&ie=UTF8&iwloc=&output=embed"
                frameborder="0"
                allowfullscreen>
            </iframe>
        </div>

        <div class="footer-social">
            <a href="https://instagram.com" target="_blank">
                <img src="assets/icon/instagram.png" alt="instagram">
            </a>

            <a href="https://artstation.com" target="_blank">
                <img src="assets/icon/artstation.png" alt="artstation">
            </a>

            <a href="https://tiktok.com" target="_blank">
                <img src="assets/icon/tiktok.png" alt="tiktok">
            </a>
        </div>

        <!-- Text -->
        <p class="footer-text">Muhammad Pandjie Masnegoro</p>

    </div>
</footer>
        </div>
    </div>

    <script src="assets/js/javascript.js"></script>
    <script>
      window.addEventListener('DOMContentLoaded', function () {
        var judul = document.querySelector('.judul_awal');
        if (judul) {
          judul.classList.add('dimuat');
        }
      });
    </script>
</body>
</html>