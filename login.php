<?php 
session_start();
include 'koneksi.php'; 

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($query) === 1) {
    $row = mysqli_fetch_assoc($query);
    
    if (password_verify($password, $row['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $row['id_user'];
        $_SESSION['nama'] = $row['nama'];
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('Password salah!');</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan!');</script>";
}
    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Tabungin - Login</title>
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <div class="form-box" style="width:100%; max-width:400px;">
        <h2 style="text-align:center; color:var(--primary-red);">Masuk Tabungin</h2>
        
        <?php if(isset($error)) : ?>
            <p style="color:red; text-align:center; font-style:italic;">Username/Password Salah!</p>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="login" class="btn btn-primary" style="width:100%;">Login Sekarang</button>
            <p style="text-align:center; font-size:0.8rem; margin-top:15px;">
                Belum join? <a href="register.php" style="color:var(--primary-red);">Daftar Akun</a>
            </p>
        </form>
    </div>
</body>
</html>