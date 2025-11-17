<?php
include 'koneksi.php';
$id_alumni= $_GET['id_alumni'];
mysqli_query($conn, "DELETE FROM alumni WHERE id_alumni=$id_alumni");
header("Location: index.php");
?>