<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';
$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tabungan - <?= $nama; ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 10px; text-align: left; }
        th { background: #f0f0f0; }
        .header { text-align: center; border-bottom: 2px solid #A04747; padding-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TRANSAKSI TABUNGIN</h1>
        <p>Nama User: <?= $nama; ?> | Tanggal Cetak: <?= date('d-m-Y'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $sql = mysqli_query($conn, "SELECT * FROM transaksi WHERE user_id = $user_id ORDER BY tanggal_transaksi DESC");
            while($row = mysqli_fetch_assoc($sql)) {
                echo "<tr>
                    <td>$no</td>
                    <td>{$row['tanggal_transaksi']}</td>
                    <td>{$row['keterangan']}</td>
                    <td>".ucfirst($row['jenis'])."</td>
                    <td>Rp ".number_format($row['nominal'], 0, ',', '.')."</td>
                </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>

    <script>
        window.print(); 
    </script>
</body>
</html>