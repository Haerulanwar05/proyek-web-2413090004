<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $tmpt = $_POST['tempat_lahir'];
    $tgl = $_POST['tanggal_lahir'];
    $jurusan = $_POST['id_jurusan'];
    $ipk = $_POST['ipk'];

    $sql = "INSERT INTO mahasiswa VALUES ('$nim', '$nama', '$tmpt', '$tgl', '$jurusan', '$ipk')";
    if (mysqli_query($conn, $sql)) {
        header("Location: DaftarMahasiswa.php");
    }
}

$query_jurusan = mysqli_query($conn, "SELECT * FROM jurusan");
?>

<h3>Tambah Mahasiswa</h3>
<form method="POST">
    NIM: <input type="text" name="nim" required><br>
    Nama: <input type="text" name="nama" required><br>
    Tempat Lahir: <input type="text" name="tempat_lahir"><br>
    Tanggal Lahir: <input type="date" name="tanggal_lahir"><br>
    Jurusan:
    <select name="id_jurusan">
        <?php while ($j = mysqli_fetch_assoc($query_jurusan)): ?>
            <option value="<?= $j['id_jurusan']; ?>">
                <?= $j['nama_jurusan']; ?>
            </option>
        <?php endwhile; ?>
    </select><br>
    IPK: <input type="number" step="0.01" name="ipk"><br>
    <button type="submit" name="submit">Simpan</button>
</form>