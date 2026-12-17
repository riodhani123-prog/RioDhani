<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $nama_pemilik  = $_POST['nama_pemilik'];
    $no_hp         = $_POST['no_hp'];
    $plat_nomor    = $_POST['plat_nomor'];
    $jenis_motor   = $_POST['jenis_motor'];
    $jenis_service = $_POST['jenis_service'];
    $keluhan       = $_POST['keluhan'];
    $tgl_service   = $_POST['tgl_service'];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO service_motor (nama_pemilik, no_hp, plat_nomor, jenis_motor, jenis_service, keluhan, tgl_service) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssssss", $nama_pemilik, $no_hp, $plat_nomor, $jenis_motor, $jenis_service, $keluhan, $tgl_service);
    mysqli_stmt_execute($stmt);

    header("Location: tampil_service.php");
    exit;
}
header("Location: Formulir_Servicesmotor.html");
?>