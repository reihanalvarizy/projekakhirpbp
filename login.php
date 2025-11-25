<?php
session_start();

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['isLogin'])) {
    header('location:dashboard.php');
    exit();
}

$error = '';

if (isset($_POST['Login'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $koneksi = mysqli_connect('localhost', 'root', '', 'datatiga');

    if (!$koneksi) {
        $error = "Gagal koneksi database.";
    } else {
        $login = "SELECT * FROM username WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($koneksi, $login);

        if ($result->num_rows > 0) {
            // Simpan session
            $_SESSION['isLogin'] = true;
            $_SESSION['user'] = $username;
            
            header('location:dashboard.php');
            exit();
        } else {
            $error = "Username atau password salah";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>.error{color:red;}</style>
</head>
<body>

    <h1>Login</h1>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <p>Username <input type="text" name="username" required></p>
        <p>Password <input type="password" name="password" required></p>
        <p><input type="submit" name="Login" value="Login"></p>
    </form>

</body>
</html>
