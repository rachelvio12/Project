<?php 
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $npm = $_POST['npm'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "UPDATE mahasiswa SET 
        nama='$nama', 
        npm='$npm', 
        jurusan='$jurusan'
        WHERE id='$id'"
    );

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-card">
    <h2 class="form-title">Edit Data Mahasiswa</h2>

    <form method="post">

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $d['nama']; ?>" required>
        </div>

        <div class="form-group">
            <label>NPM</label>
            <input type="number" name="npm" value="<?= $d['npm']; ?>" required>
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" value="<?= $d['jurusan']; ?>" required>
        </div>

        <button type="submit" name="submit" class="submit-btn">Update</button>
    </form>

    <a href="index.php" class="back-btn">← Kembali</a>
</div>

</body>
</html>
