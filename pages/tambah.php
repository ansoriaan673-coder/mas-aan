<?php
include "../config/database.php";

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];

    $query = mysqli_prepare(
        $conn,
        "INSERT INTO mahasiswa (nama, nim, jurusan)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $query, "sss", $nama, $nim, $jurusan
    );

    mysqli_stmt_execute($query);

    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h1>Tambah Mahasiswa</h1>

    <form method="POST">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Jurusan</label>
        <input type="text" name="jurusan" required>

        <button type="submit" name="simpan" class="btn tambah">
            Simpan Data
        </button>

        <a href="../index.php" class="btn kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>