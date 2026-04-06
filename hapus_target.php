<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $query = "DELETE FROM targets WHERE id_target = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Target berhasil dihapus!'); window.location='target.php';</script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
}
?>