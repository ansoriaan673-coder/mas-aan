<?php
include "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID tidak valid.");
}

$query = mysqli_prepare(
    $conn,
    "SELECT * FROM mahasiswa WHERE id = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data mahasiswa tidak ditemukan.");
}

if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];

    $update = mysqli_prepare(
        $conn,
        "UPDATE mahasiswa
         SET nama = ?, nim = ?, jurusan = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $update, "sssi", $nama, $nim, $jurusan, $id
    );

    mysqli_stmt_execute($update);

    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h1>Edit Mahasiswa</h1>

    <form method="POST">

        <label>Nama Lengkap</label>
        <input type="text" name="nama"
            value="<?= htmlspecialchars($data['nama']); ?>"
            required>

        <label>NIM</label>
        <input type="text" name="nim"
            value="<?= htmlspecialchars($data['nim']); ?>"
            required>

        <label>Jurusan</label>
        <input type="text" name="jurusan"
            value="<?= htmlspecialchars($data['jurusan']); ?>"
            required>

        <button type="submit" name="update" class="btn edit">
            Update Data
        </button>

        <a href="../index.php" class="btn kembali">
            Kembali
        </a>

    </form>

</div>

</body>
</html>