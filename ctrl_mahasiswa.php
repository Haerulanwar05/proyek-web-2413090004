<?php
include 'koneksi.php';

// Ambil data mahasiswa berdasarkan NIM
$nim = $_GET['nim'];
$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $tmpt = $_POST['tempat_lahir'];
    $tgl = $_POST['tanggal_lahir'];
    $jurusan = $_POST['id_jurusan'];
    $ipk = $_POST['ipk'];

    // Update data mahasiswa
    $sql = "UPDATE mahasiswa SET nama='$nama', tempat_lahir='$tmpt', tanggal_lahir='$tgl', id_jurusan='$jurusan', ipk='$ipk' WHERE nim='$nim'";
    if (mysqli_query($conn, $sql)) {
        header("Location: DaftarMahasiswa.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Ambil data jurusan untuk dropdown
$query_jurusan = mysqli_query($conn, "SELECT * FROM jurusan");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Mahasiswa</title>
</head>

<body>
    <h3>Edit Mahasiswa</h3>
    <form method="POST">
        NIM: <input type="text" name="nim" value="<?= $data['nim']; ?>" readonly><br>
        Nama: <input type="text" name="nama" value="<?= $data['nama']; ?>" required><br>
        Tempat Lahir: <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir']; ?>"><br>
        Tanggal Lahir: <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir']; ?>"><br>
        Jurusan:
        <select name="id_jurusan">
            <?php while ($j = mysqli_fetch_assoc($query_jurusan)): ?>
                <option value="<?= $j['id_jurusan']; ?>" <?= ($j['id_jurusan'] == $data['id_jurusan']) ? 'selected' : ''; ?>>
                    <?= $j['nama_jurusan']; ?>
                </option>
            <?php endwhile; ?>
        </select><br>
        IPK: <input type="number" step="0.01" name="ipk" value="<?= $data['ipk']; ?>"><br>
        <button type="submit" name="submit">Simpan Perubahan</button>
        <a href="DaftarMahasiswa.php">Batal</a>
    </form>
</body>

</html>