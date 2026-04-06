<?php
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "db_tabungin"; 
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>