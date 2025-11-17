<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    
    <div class="container">
        <h2>Tambah Data Alumni
        <form method="POST">
            <input type="text" name="nama_lengkap" placeholder="Nama_Lengkap" required>
            <input type="text" name="tahun_lulus" placeholder="Tahun_Lulus" required>
            <input type="text" name="jurusan" placeholder="Jurusan" required>
            <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan_Saat_Ini" required>
            <input type="text" name="nomor_telepon" placeholder="Nomor_Telepon" required>
            <input type="text" name="email" placeholder="Email" required>
            <textarea name="alamat" placeholder="Alamat" required></textarea>
            <button type="submit" name="submit">Simpan</button>
        </from>
    </div>

    <?php
    if (isset($_POST['submit'])) {

        $nama = $_POST['nama_lengkap'];
        $tahun = $_POST['tahun_lulus'];
        $jurusan = $_POST['jurusan'];
        $pekerjaan = $_POST['pekerjaan_saat_ini'];
        $telp = $_POST['nomor_telepon'];
        $email = $_POST['email'];
        $alamat = $_POST['alamat'];

        $sql = "INSERT INTO alumni 
                (nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat)
                VALUES 
                ('$nama', '$tahun', '$jurusan', '$pekerjaan', '$telp', '$email', '$alamat')";

        if (mysqli_query($conn, $sql)) {
            echo "<p class='nut'>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
        } else {
            echo "<p>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</body>
</html>
