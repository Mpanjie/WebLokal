<?php
session_start();
include 'config.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$target_dir = "assets/img/";

// 1. Proses Update Gambar/Teks Utama
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambar_lama = $_POST['gambar_lama'];

    if ($_FILES['gambar_baru']['name'] != "") {
        $nama_file = time() . "_" . $_FILES['gambar_baru']['name'];
        move_uploaded_file($_FILES['gambar_baru']['tmp_name'], $target_dir . $nama_file);
    } else {
        $nama_file = $gambar_lama;
    }

    mysqli_query($conn, "UPDATE konten SET judul='$judul', deskripsi='$deskripsi', gambar='$nama_file' WHERE id=$id");
    header("Location: admin.php?status=sukses_update");
    exit;
}

// 2. Proses Tambah Gambar Art Grid (Gallery)
if (isset($_POST['tambah_gallery'])) {
    if ($_FILES['gambar_gallery']['name'] != "") {
        $nama_file = "gallery_" . time() . "_" . $_FILES['gambar_gallery']['name'];
        if (move_uploaded_file($_FILES['gambar_gallery']['tmp_name'], $target_dir . $nama_file)) {
            // Insert data baru dengan posisi 'gallery'
            mysqli_query($conn, "INSERT INTO konten (posisi, judul, deskripsi, gambar) VALUES ('gallery', '', '', '$nama_file')");
        }
    }
    header("Location: admin.php?status=sukses_tambah");
    exit;
}

// 3. Proses Hapus Gambar Art Grid
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $query_file = mysqli_query($conn, "SELECT gambar FROM konten WHERE id = $id_hapus");
    $data_file = mysqli_fetch_assoc($query_file);
    
    // Hapus file fisik dari folder
    if ($data_file && file_exists($target_dir . $data_file['gambar'])) {
        unlink($target_dir . $data_file['gambar']);
    }
    // Hapus data dari database
    mysqli_query($conn, "DELETE FROM konten WHERE id = $id_hapus");
    header("Location: admin.php?status=sukses_hapus");
    exit;
}

// Ambil data untuk ditampilkan
$semua_konten = mysqli_query($conn, "SELECT * FROM konten WHERE posisi = 'utama'");
$data_gallery = mysqli_query($conn, "SELECT * FROM konten WHERE posisi = 'gallery' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Full Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .card { border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; display: flex; gap: 15px; background: #f9f9f9; }
        .card img { width: 150px; height: 150px; object-fit: cover; }
        .input { width: 100%; margin-bottom: 10px; padding: 8px; box-sizing: border-box; }
        .tombol { background: #4CAF50; color: white; border: none; padding: 8px 15px; cursor: pointer; }
        .tombol-merah { background: #f44336; color: white; text-decoration: none; padding: 5px 10px; display: inline-block; margin-top: 10px; }
        .gallery-grid { display: flex; flex-wrap: wrap; gap: 15px; }
        .gallery-item { border: 1px solid #ddd; padding: 10px; text-align: center; background: white; }
        hr { margin: 30px 0; }
    </style>
</head>
<body>
    <h1>Manajemen Gambar & Konten</h1>
    <a href="index.php">← Kembali ke Website</a>
    <hr>

    <h2>1. Edit Konten Utama (Header)</h2>
    <?php while($row = mysqli_fetch_assoc($semua_konten)) : ?>
    <div class="card">
        <img src="assets/img/<?= $row['gambar'] ?>">
        <form action="" method="POST" enctype="multipart/form-data" style="flex: 1;">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="gambar_lama" value="<?= $row['gambar'] ?>">
            
            <strong>Posisi: <?= strtoupper($row['posisi']) ?></strong><br><br>
            
            <input type="text" name="judul" value="<?= $row['judul'] ?>" class="input" placeholder="Judul">
            <textarea name="deskripsi" class="input" placeholder="Deskripsi" rows="4"><?= $row['deskripsi'] ?></textarea>
            
            <label>Ganti Gambar:</label><br>
            <input type="file" name="gambar_baru" style="margin-bottom: 10px;"><br>
            <button type="submit" name="update" class="tombol">Simpan Perubahan</button>
        </form>
    </div>
    <?php endwhile; ?>

    <hr>

    <h2>Tambah gambar</h2>
    <div class="card">
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Pilih Gambar</label><br><br>
            <input type="file" name="gambar_gallery" required>
            <button type="submit" name="tambah_gallery" class="tombol" style="background: #2196F3;">+ Tambah Gambar</button>
        </form>
    </div>

    <h2>Daftar Album</h2>
    <div class="gallery-grid">
        <?php while($g = mysqli_fetch_assoc($data_gallery)) : ?>
        <div class="gallery-item">
            <img src="assets/img/<?= $g['gambar'] ?>" style="width: 150px; height: 100px; object-fit: cover;"><br>
            <a href="admin.php?hapus=<?= $g['id'] ?>" class="tombol-merah" onclick="return confirm('Hapus?')">Hapus</a>
        </div>
        <?php endwhile; ?>
    </div>

</body>
</html>