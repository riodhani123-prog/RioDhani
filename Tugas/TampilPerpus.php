<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman Perpustakaan Kota Madiun</title>
</head>
<body>
    <h2>DATA PEMINJAMAN BUKU - PERPUSTAKAAN KOTA MADIUN</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>No. Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
        </tr>
        <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM perpus ORDER BY id DESC");
            while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama']); ?></td>
            <td><?php echo htmlspecialchars($data['no_anggota']); ?></td>
            <td><?php echo htmlspecialchars($data['judul_buku']); ?></td>
            <td><?php echo $data['tgl_pinjam']; ?></td>
            <td><?php echo $data['tgl_kembali']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>