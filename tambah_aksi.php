<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$npm = $_POST['npm'];
$jurusan = $_POST['jurusan'];

mysqli_query($koneksi, "INSERT INTO mahasiswa VALUES(NULL,'$nama','$npm','$jurusan')");

header("location:index.php");
?>
