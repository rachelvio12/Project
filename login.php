<?php
session_start();
include 'koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <!-- GANTI STYLE NYA JADI STYLE-LOGIN.CSS -->
    <link rel="stylesheet" href="style-login.css">
</head>

<body>

<div class="login-container">
    
    <img src="logo-gunadarma.jpg" class="logo">

    <h2>Login Mahasiswa</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <?php if($error != "") { ?>
        <p class="error"><?= $error ?></p>
    <?php } ?>
</div>

</body>
</html>
