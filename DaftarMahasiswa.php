<?php
include 'koneksi.php';

// Logika Pencarian
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = $_GET['keyword'];
    $query = "SELECT m.*, j.nama_jurusan, f.nama_fakultas 
              FROM mahasiswa m
              JOIN jurusan j ON m.id_jurusan = j.id_jurusan
              JOIN fakultas f ON j.id_fakultas = f.id_fakultas
              WHERE m.nama LIKE '%$keyword%' OR m.nim LIKE '%$keyword%'";
} else {
    $query = "SELECT m.*, j.nama_jurusan, f.nama_fakultas 
              FROM mahasiswa m
              JOIN jurusan j ON m.id_jurusan = j.id_jurusan
              JOIN fakultas f ON j.id_fakultas = f.id_fakultas";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Daftar Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Daftar Mahasiswa</h2>

    <a href="tambah.php">[+] Tambah Data Baru</a><br><br>

    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Cari Nama atau NIM..." value="<?= $keyword; ?>">
        <button type="submit" name="cari">Cari</button>
        <a href="DaftarMahasiswa.php">Reset</a>
    </form>

    <br>
    <table>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Fakultas</th>
            <th>Jurusan</th>
            <th>IPK</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>
                    <?= $row['nim']; ?>
                </td>
                <td>
                    <?= $row['nama']; ?>
                </td>
                <td>
                    <?= $row['tempat_lahir']; ?>
                </td>
                <td>
                    <?= $row['tanggal_lahir']; ?>
                </td>
                <td>
                    <?= $row['nama_fakultas']; ?>
                </td>
                <td>
                    <?= $row['nama_jurusan']; ?>
                </td>
                <td>
                    <?= $row['ipk']; ?>
                </td>
                <td>
                    <a href="edit.php?nim=<?= $row['nim']; ?>">Edit</a> |
                    <a href="hapus.php?nim=<?= $row['nim']; ?>" onclick="return confirm('Yakin hapus?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>

</html>