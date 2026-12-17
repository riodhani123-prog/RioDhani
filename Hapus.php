<?php
include 'koneksi.php';

$npm = $_GET['npm'];
$stmt = mysqli_prepare($koneksi, "DELETE FROM mahasiswa WHERE npm = ?");
mysqli_stmt_bind_param($stmt, "s", $npm);
mysqli_stmt_execute($stmt) or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
exit;
?>