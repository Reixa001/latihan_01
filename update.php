<?php
include 'koneksi.php';

$id = $_POST['id'];
$Nama_Mahasiswa = $_POST['nama_mahasiswa'];
$Prodi_Mahasiswa = $_POST['prodi_mahasiswa'];

mysqli_query($koneksi, "UPDATE mahasiswa SET nama_mahasiswa='$Nama_Mahasiswa', prodi_mahasiswa='$Prodi_Mahasiswa' WHERE id='$id'");

header("location:index.php");
?>
