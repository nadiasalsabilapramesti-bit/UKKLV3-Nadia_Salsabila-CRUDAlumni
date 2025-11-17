<?php
include 'koneksi.php';
$id = $_GET['id_alumni'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alumni WHERE id_alumni=$id_alumni"));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Edit Data Alumni</h2>

    <form method="POST">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="<?= $data['nama_lengkap'] ?>" required>
        <input type="text" name="tahun_lulus" placeholder="Tahun Lulus" value="<?= $data['tahun_lulus'] ?>" required>
        <input type="text" name="jurusan" placeholder="Jurusan" value="<?= $data['jurusan'] ?>" required>
        <input type="text" name="pekerjaan_saat_ini" placeholder="Pekerjaan Saat Ini" value="<?= $data['pekerjaan_saat_ini'] ?>" required>
        <input type="text" name="nomor_telepon" placeholder="Nomor Telepon" value="<?= $data['nomor_telepon'] ?>" required>
        <input type="text" name="email" placeholder="Email" value="<?= $data['email'] ?>" required>
        <textarea name="alamat" placeholder="Alamat" required><?= $data['alamat'] ?></textarea>
        
        <button type="submit" name="update">Update</button>
    </form>

    <?php
    if (isset($_POST['update'])) {

        $nama = $_POST['nama_lengkap'];
        $tahun = $_POST['tahun_lulus'];
        $jurusan = $_POST['jurusan'];
        $pekerjaan = $_POST['pekerjaan_saat_ini'];
        $telepon = $_POST['nomor_telepon'];
        $email = $_POST['email'];
        $alamat = $_POST['alamat'];

        $sql = "UPDATE alumni SET 
                nama_lengkap='$nama',
                tahun_lulus='$tahun',
                jurusan='$jurusan',
                pekerjaan_saat_ini='$pekerjaan',
                nomor_telepon='$telepon',
                email='$email',
                alamat='$alamat'
                WHERE id_alumni=$id";

        mysqli_query($conn, $sql);

        echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>
</html>
