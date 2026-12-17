<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $nama_pasien   = $_POST['nama_pasien'];
    $umur          = (int) $_POST['umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $poli          = $_POST['poli'];
    $keluhan       = $_POST['keluhan'];
    $tgl_kunjungan = $_POST['tgl_kunjungan'];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO klinik_pasien (nama_pasien, umur, jenis_kelamin, poli, keluhan, tgl_kunjungan) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sissss", $nama_pasien, $umur, $jenis_kelamin, $poli, $keluhan, $tgl_kunjungan);
    mysqli_stmt_execute($stmt);

    header("Location: tampil_klinik.php");
    exit;
}
header("Location: Formulir_kliniksehat.html");
?>