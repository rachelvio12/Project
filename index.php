<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// --- KODE DEBUGGING DIMULAI DI SINI ---
echo '<pre>';
print_r($_SESSION);
echo '</pre>';
// --- KODE DEBUGGING SELESAI ---
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>Data Mahasiswa</h1>
    <p>Halo, <?= $_SESSION['nama']; ?> | <a href="logout.php">Logout</a></p>
</div>

<div class="table-card">

    <h2 class="page-title">Data Mahasiswa</h2>

    <a href="tambah.php" class="add-btn">+ Tambah Data</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?= $d['id']; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['npm']; ?></td>
            <td><?= $d['jurusan']; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id']; ?>" class="btn-edit">Edit</a>
                <a href="hapus.php?id=<?= $d['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>