<?php 
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $npm = $_POST['npm'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "INSERT INTO mahasiswa VALUES('', '$nama', '$npm', '$jurusan')");
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-card">
    <h2 class="form-title">Tambah Data Mahasiswa</h2>

    <form method="post">

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>NPM</label>
            <input type="number" name="npm" required>
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" required>
        </div>

        <button type="submit" name="submit" class="submit-btn">Simpan</button>
    </form>

    <a href="index.php" class="back-btn">← Kembali</a>
</div>

</body>
</html>
