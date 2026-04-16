<?php
session_start();
include 'config.php';

// 1. Inisialisasi variabel error dengan string kosong agar tidak "Undefined"
$error = ""; 

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row['password'])) {
            // Set session
            $_SESSION['login']    = true;
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];

            // 2. Gunakan strtolower() untuk memastikan perbandingan huruf kecil semua
            $role_user = strtolower(trim($row['role']));

            if ($role_user === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Potensi-Lokal/assets/css/login.css">
    <title>Login - GambarWeb</title>
</head>
<body>
    <div class="container">
        <div class="content-kiri"><img src="../Potensi-Lokal/assets/img/gradient.jpg" class="gambarKiri"></div>
        <div class="content-kanan">
            <div class="isi-konten-kanan">
                <h1 class="judul">Login</h1>
                
                <?php if(!empty($error)) : ?>
                    <p style="color:red; font-weight: bold;"><?php echo $error; ?></p>
                <?php endif; ?>

                <form action="login.php" method="post" class="form-register">
                    <input type="email" name="email" placeholder="Email" class="input" required>
                    <input type="password" name="password" placeholder="Password" class="input" required>
                    <button type="submit" name="login" class="tombol">Login</button>
                </form>
            </div>
            <p class="SudahLogin">Belum punya akun? <a href="register.php">Daftar</a></p>
        </div>
    </div>
</body>
</html>