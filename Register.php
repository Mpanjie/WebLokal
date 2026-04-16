<?php
include 'config.php';
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek_email = mysqli_query($conn, "SELECT email FROM user WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $pesan = "Email sudah terdaftar!";
    } else {
        $query = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$password')";
        if (mysqli_query($conn, $query)) {
            $pesan = "Registrasi Berhasil! <a href='login.php'>Login di sini</a>";
        } else {
            $pesan = "Gagal: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../Potensi-Lokal/assets/css/login.css">
    <title>Register - GambarWeb</title>
</head>
<body>
    <div class="container">
        <div class="content-kiri"><img src="gradient.jpg" class="gambarKiri"></div>
        <div class="content-kanan">
            <div class="isi-konten-kanan">
                <h1 class="judul">Register</h1>
                <p style="color: red;"><?php echo $pesan; ?></p>
                <form action="register.php" method="post" class="form-register">
                    <input type="text" name="username" placeholder="Username" class="input" required>
                    <input type="email" name="email" placeholder="Email" class="input" required>
                    <input type="password" name="password" placeholder="Password" class="input" required>
                    <button type="submit" class="tombol">Register</button>
                </form>
            </div>
            <p class="SudahLogin">Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>