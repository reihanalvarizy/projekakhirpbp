<?php
session_start();

// Pastikan user sudah login
if(!isset($_SESSION['isLogin'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

$koneksi = mysqli_connect('localhost', 'root', '', 'datatiga');

// Jika tombol submit ditekan
if (isset($_POST['button'])) {
    $username = $_SESSION['user'];
    $lama = $_POST['password_lama'];
    $baru = $_POST['password_baru'];

    if (!$koneksi) {
        $error = "Koneksi database gagal.";
    } else {
        // Cek password lama
        $query = "SELECT * FROM username WHERE username = '$username' AND password = '$lama'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) == 0) {
            $error = "Password lama salah.";
        } else {
            // Update password baru
            $update = "UPDATE username SET password='$baru' WHERE username='$username'";
            if (mysqli_query($koneksi, $update)) {
                $success = "Password berhasil diganti!";
            } else {
                $error = "Gagal mengganti password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>

<body>
    <h1>Ganti Password</h1>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form action="gantipw.php" method="POST">
        <p>Password Lama <input type="password" name="password_lama" required></p>
        <p>Password Baru <input type="password" name="password_baru" required></p>
        <p><input type="submit" name="button" value="Ganti"></p>
    </form>

    <p><a href="dashboard.php">Kembali</a></p>

</body>
</html>
