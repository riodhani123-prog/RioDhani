<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Service Motor</title>
</head>
<body>
    <h2>DATA SERVICE MOTOR</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Pemilik</th>
            <th>No. HP</th>
            <th>Plat Nomor</th>
            <th>Jenis Motor</th>
            <th>Jenis Service</th>
            <th>Keluhan</th>
            <th>Tanggal Service</th>
        </tr>
        <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM service_motor ORDER BY id DESC");
            while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama_pemilik']); ?></td>
            <td><?php echo htmlspecialchars($data['no_hp']); ?></td>
            <td><?php echo htmlspecialchars($data['plat_nomor']); ?></td>
            <td><?php echo htmlspecialchars($data['jenis_motor']); ?></td>
            <td><?php echo htmlspecialchars($data['jenis_service']); ?></td>
            <td><?php echo htmlspecialchars($data['keluhan']); ?></td>
            <td><?php echo $data['tgl_service']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <br/>
    <a href="Formulir_Servicesmotor.html">Kembali ke Formulir</a>
</body>
</html>