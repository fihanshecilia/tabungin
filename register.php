<?php 
include 'koneksi.php'; 

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah terpakai, dawg! Cari yang lain.');</script>";
    } else {
        $password_fix = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (nama, username, password, saldo_total) VALUES ('$nama', '$username', '$password_fix', 0)";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Tabungin - Daftar</title>
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <div class="form-box" style="width:100%; max-width:400px;">
        <h2 style="text-align:center; color:var(--primary-red);">Daftar Tabungin</h2>
        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="register" class="btn btn-primary" style="width:100%;">Buat Akun</button>
            <p style="text-align:center; font-size:0.8rem; margin-top:15px;">
                Udah punya akun? <a href="login.php" style="color:var(--primary-red);">Login di sini</a>
            </p>
        </form>
    </div>
</body>
</html>