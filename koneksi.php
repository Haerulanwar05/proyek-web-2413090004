<?php
$host = "localhost";
$user = "root";
$pass = ""; // Kosongkan jika menggunakan settingan default XAMPP
$db = "kampus_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>