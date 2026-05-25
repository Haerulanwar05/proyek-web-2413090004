<?php
include 'koneksi.php';
$nim = $_GET['nim'];

if (mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'")) {
    header("Location: DaftarMahasiswa.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
    echo "<br><a href='DaftarMahasiswa.php'>Kembali ke Daftar Mahasiswa</a>";
}
?>