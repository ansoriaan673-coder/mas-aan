<?php
include "config/database.php";

$data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <h1>Data Mahasiswa</h1>
    <p class="subtitle">Aplikasi Pengelolaan Data Mahasiswa</p>

    <a href="pages/tambah.php" class="btn tambah">
        + Tambah Mahasiswa
    </a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['nim']); ?></td>
            <td><?= htmlspecialchars($row['jurusan']); ?></td>
            <td>
                <a href="pages/edit.php?id=<?= $row['id']; ?>"
                   class="btn edit">Edit</a>

                <a href="pages/hapus.php?id=<?= $row['id']; ?>"
                   class="btn hapus"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                   Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>