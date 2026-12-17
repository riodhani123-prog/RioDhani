<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $nama        = $_POST['nama'];
    $no_anggota  = $_POST['no_anggota'];
    $judul_buku  = $_POST['judul_buku'];
    $tgl_pinjam  = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO perpus (nama, no_anggota, judul_buku, tgl_pinjam, tgl_kembali) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $no_anggota, $judul_buku, $tgl_pinjam, $tgl_kembali);
    mysqli_stmt_execute($stmt);

    header("Location: tampil_perpus.php");
    exit;
}
header("Location: Formulir_Perpuskotamadiun.html");
?>