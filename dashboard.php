<?php 
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama'];

$q_user = mysqli_query($conn, "SELECT saldo_total FROM users WHERE id_user = $user_id");
$d_user = mysqli_fetch_assoc($q_user);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard - Tabungin</title>
</head>
<body>
<div class="main-layout">
    <aside class="sidebar">
        <div class="logo">TABUNGIN</div>
        <nav>
            <a href="dashboard.php" class="active">Beranda</a>
            <a href="transaksi.php">Transaksi</a>
            <a href="target.php">Target</a>
            <a href="laporan.php">Cetak Laporan</a> <a href="logout.php" style="margin-top: 50px; border: 1px solid #ffaaaa;">Keluar</a>
        </nav>
    </aside>

    <main class="content">
        <div class="balance-card">
            <h2>Total Saldo Saat Ini</h2>
            <div class="amount">Rp <?= number_format($d_user['saldo_total'], 0, ',', '.'); ?></div>
        </div>

        <div style="display: flex; gap: 20px;">
            <div style="flex: 2;">
                <h3>Progress Wishlist</h3>
                <?php 
                $q_target = mysqli_query($conn, "SELECT * FROM targets WHERE user_id = $user_id");
               
                if (mysqli_num_rows($q_target) == 0) {
                    echo "<div class='card' style='text-align:center; padding:30px;'>
                            <p style='color:var(--grey-text);'>Belum ada target nih.<br>Yuk, buat mimpi pertama kamu!</p>
                            <a href='target.php' class='btn btn-primary' style='font-size:0.8rem;'>+ Buat Target</a>
                          </div>";
                } else {
                    while($t = mysqli_fetch_assoc($q_target)) {
                        $persen = ($t['terkumpul'] / $t['nominal_target']) * 100;
                        if($persen > 100) $persen = 100;
                        
                        $color = "var(--primary-red)";
                        if($persen > 80) $color = "var(--success)";
                    ?>
                    <div class="card" style="margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between;">
                            <strong><?= $t['nama_barang']; ?></strong>
                            <span><?= round($persen); ?>%</span>
                        </div>
                        <div class="progress-container">
                            <div class="progress-bar" style="width: <?= $persen; ?>%; background: <?= $color; ?>;"></div>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <small>Terkumpul: Rp <?= number_format($t['terkumpul']); ?></small>
                            <a href="hapus_target.php?id=<?= $t['id_target']; ?>" style="color:red; font-size:0.7rem; text-decoration:none;" onclick="return confirm('Yakin mau hapus target ini?')">Hapus</a>
                        </div>
                    </div>
                    <?php } 
                } ?>
            </div>

            <div style="flex: 1;">
                <h3>🕒 Aktivitas Terakhir</h3>
                <div class="table-container" style="padding: 10px;">
                    <?php 
                    $q_log = mysqli_query($conn, "SELECT * FROM transaksi WHERE user_id = $user_id ORDER BY id_transaksi DESC LIMIT 5");
                    
                    if (mysqli_num_rows($q_log) == 0) {
                        echo "<p style='text-align:center; color:var(--grey-text); font-size:0.8rem; padding:20px;'>Belum ada transaksi.</p>";
                    } else {
                        while($l = mysqli_fetch_assoc($q_log)) {
                            $class = ($l['jenis'] == 'masuk') ? 'text-in' : 'text-out';
                            $icon = ($l['jenis'] == 'masuk') ? '➕' : '➖';
                        ?>
                        <div style="border-bottom: 1px solid #eee; padding: 10px 0;">
                            <span class="<?= $class; ?>" style="font-weight: bold;"><?= $icon; ?> Rp <?= number_format($l['nominal']); ?></span><br>
                            <small style="color: var(--grey-text);"><?= $l['keterangan']; ?></small>
                        </div>
                        <?php } 
                    } ?>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>