<?php
$error = '';

if(isset($_POST['button'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $koneksi = mysqli_connect('localhost','root', '', 'datatiga');

    if (!$koneksi) {
        $error = "Koneksi database gagal";
    } else {
        $check_query = "SELECT * FROM username WHERE username = '$username'";
        $result = mysqli_query($koneksi, $check_query);
        
        if(mysqli_num_rows($result) > 0) {
            $error = "Username sudah digunakan";
        } else {
            $query = "INSERT INTO username (username, password) VALUES ('$username','$password')";
            if(mysqli_query($koneksi, $query)) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Terjadi kesalahan";
            }
        }
        mysqli_close($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        .error { color: red; }
    </style>
</head>

<body>
    <h1>Register</h1>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <p>Username <input type="text" name="username"></p>
        <p>Password <input type="password" name="password"></p>
        <p><input type="submit" name="button" value="Register"></p>
    </form>

    <p><a href="login.php">Login</a></p>

</body>
</html>