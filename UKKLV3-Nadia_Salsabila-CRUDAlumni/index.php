<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>DATA ALUMNI SMK TELKOM LAMPUNG</h2>
    <a href="tambah.php">Tambah data</a>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan Saat Ini</th>
            <th>Nomor Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        
        <?php
        $angka = 1;
        $result = mysqli_query($conn, "SELECT * FROM alumni");
        while ($row = mysqli_fetch_assoc($result)) {
            $no = $angka++;
            echo "<tr>
                <td>$no</td>
                <td>{$row['nama_lengkap']}</td>
                <td>{$row['tahun_lulus']}</td>
                <td>{$row['jurusan']}</td>
                <td>{$row['pekerjaan_saat_ini']}</td>
                <td>{$row['nomor_telepon']}</td>
                <td>{$row['email']}</td>
                <td>{$row['alamat']}</td>
                <td>
                    <a href='edit.php?id={$row['id_alumni']}'>Edit</a> |
                    <a href='hapus.php?id={$row['id_alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>

</html>
