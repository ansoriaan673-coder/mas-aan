<?php
$id = $_GET['id'];

$cnn->query!("DELETE FROM mahasiswa WHERE id = $id");
header("Location: ../index.php?page=home");
exit;
?>