<?php
include 'koneksi.php';

$Nama_Mahasiswa = $_POST['nama_mahasiswa'];
$Prodi_Mahasiswa = $_POST['prodi_mahasiswa'];

mysqli_query($koneksi, "INSERT INTO mahasiswa VALUES ('', '$Nama_Mahasiswa', '$Prodi_Mahasiswa')");

header("location:index.php");
?>
