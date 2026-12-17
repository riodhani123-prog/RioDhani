<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien Klinik Sehat</title>
</head>
<body>
    <h2>DATA PASIEN - KLINIK SEHAT</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Poli</th>
            <th>Keluhan</th>
            <th>Tanggal Kunjungan</th>
        </tr>
        <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM klinik_pasien ORDER BY id DESC");
            while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama_pasien']); ?></td>
            <td><?php echo $data['umur']; ?></td>
            <td><?php echo htmlspecialchars($data['jenis_kelamin']); ?></td>
            <td><?php echo htmlspecialchars($data['poli']); ?></td>
            <td><?php echo htmlspecialchars($data['keluhan']); ?></td>
            <td><?php echo $data['tgl_kunjungan']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <br/>
    <a href="Formulir_kliniksehat.html">Kembali ke Formulir</a>
</body>
</html> 