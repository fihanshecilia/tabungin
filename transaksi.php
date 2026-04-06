<?php 
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
$user_id = $_SESSION['user_id'];

if (isset($_POST['simpan_transaksi'])) {
    $jenis = $_POST['jenis'];
    $nominal = $_POST['nominal'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $target_id = $_POST['target_id']; 

    $q_cek = mysqli_query($conn, "SELECT saldo_total FROM users WHERE id_user = $user_id");
    $d_cek = mysqli_fetch_assoc($q_cek);
    
    if ($jenis == 'keluar' && $nominal > $d_cek['saldo_total']) {
        echo "<script>alert('Saldo nggak cukup, dawg! Tabung lagi yuk.'); window.location='tambah_transaksi.php';</script>";
    } else {
        $query = "INSERT INTO transaksi (user_id, jenis, nominal, keterangan) VALUES ('$user_id', '$jenis', '$nominal', '$keterangan')";
        mysqli_query($conn, $query);

        if ($jenis == 'masuk' && !empty($target_id)) {
            mysqli_query($conn, "UPDATE targets SET terkumpul = terkumpul + $nominal WHERE id_target = $target_id");
        }

        echo "<script>alert('Transaksi Berhasil!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Tabungin - Catat Transaksi</title>
</head>
<body>
<div class="main-layout">
    <aside class="sidebar">
        <div class="logo">TABUNGIN.</div>
        <nav>
            <a href="dashboard.php">Beranda</a>
            <a href="transaksi.php" class="active">Catat Transaksi</a>
            <a href="target.php">Buat Target</a>
            <a href="logout.php" style="margin-top: 50px; border: 1px solid #ffaaaa;">Keluar</a>
        </nav>
    </aside>

    <main class="content">
        <div class="form-box" style="max-width: 500px; margin: auto;">
            <h2 style="color: var(--primary-red);">💸 Catat Keuangan</h2>
            <form method="POST">
                <label>Jenis Transaksi</label>
                <select name="jenis" required>
                    <option value="masuk">Nabung (Uang Masuk)</option>
                    <option value="keluar">Tarik (Uang Keluar)</option>
                </select>

                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" required>

                <label>Pilih Target (Khusus Nabung)</label>
                <select name="target_id">
                    <option value="">-- Tabungan Umum --</option>
                    <?php 
                    $targets = mysqli_query($conn, "SELECT * FROM targets WHERE user_id = $user_id");
                    while($t = mysqli_fetch_assoc($targets)) {
                        echo "<option value='".$t['id_target']."'>".$t['nama_barang']."</option>";
                    }
                    ?>
                </select>

                <label>Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Contoh: Sisa uang jajan hari ini"></textarea>

                <button type="submit" name="simpan_transaksi" class="btn btn-primary" style="width:100%;">Simpan Transaksi</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>