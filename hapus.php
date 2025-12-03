<?php 
include 'koneksi.php';

$id = $_GET['id'];

// Ambil data mahasiswa untuk ditampilkan
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_array($data);

// Jika tombol konfirmasi ditekan
if (isset($_POST['hapus'])) {
    mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");
    header("location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hapus Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-card">
    <h2 class="form-title" style="color:#dc3545;">Hapus Data?</h2>

    <p style="text-align:center; font-size:16px;">
        Yakin ingin menghapus data berikut?
    </p>

    <div style="margin: 15px 0; padding:12px; background:#f9f9f9; border-radius:8px;">
        <strong>Nama:</strong> <?= $d['nama']; ?><br>
        <strong>NPM:</strong> <?= $d['npm']; ?><br>
        <strong>Jurusan:</strong> <?= $d['jurusan']; ?>
    </div>

    <form method="post">
        <button type="submit" name="hapus" class="submit-btn" 
            style="background:#dc3545;">Hapus</button>
    </form>

    <a href="index.php" class="back-btn">← Batal</a>
</div>

</body>
</html>
