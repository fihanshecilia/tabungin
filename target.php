<?php 
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$user_id = $_SESSION['user_id'];

if (isset($_POST['simpan_target'])) {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $nominal = $_POST['nominal_target'];

    $query = "INSERT INTO targets (user_id, nama_barang, nominal_target, terkumpul) 
              VALUES ('$user_id', '$nama_barang', '$nominal', 0)";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Target baru berhasil ditambahkan! Semangat nabungnya!');
                window.location='dashboard.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Tabungin - Buat Target Baru</title>
</head>
<body>
<div class="main-layout">
    <aside class="sidebar">
        <div class="logo">TABUNGIN.</div>
        <nav>
            <a href="dashboard.php">Beranda</a>
            <a href="transaksi.php">Catat Transaksi</a>
            <a href="target.php" class="active">Buat Target</a>
            <a href="logout.php" style="margin-top: 50px; border: 1px solid #ffaaaa;">Keluar</a>
        </nav>
    </aside>

    <main class="content">
        <div style="max-width: 600px; margin: auto;">
            <div class="form-box">
                <h2 style="color: var(--primary-red); margin-bottom: 5px;">Tentukan Wishlistmu</h2>
                
                <form action="" method="POST">
                    <label>Nama Barang / Tujuan</label>
                    <input type="text" name="nama_barang" placeholder="Contoh: Beli iPhone 17 atau Jalan-jalan ke Bali" required>
                    
                    <label>Nominal Target (Rp)</label>
                    <input type="number" name="nominal_target" placeholder="Contoh: 15000000" required>
                    
                    <div style="background: #FFF5F5; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid var(--soft-red);">
                        <small style="color: var(--primary-red);">
                            <strong>Tips:</strong> Pecah target besar menjadi beberapa target kecil agar lebih mudah dicapai!
                        </small>
                    </div>

                    <button type="submit" name="simpan_target" class="btn btn-primary" style="width: 100%; padding: 15px;">Mulai Menabung</button>
                    <a href="dashboard.php" style="display: block; text-align: center; margin-top: 15px; color: var(--grey-text); text-decoration: none;">Batal</a>
                    <a href="hapus_target.php?id=<?= $t['id_target']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>