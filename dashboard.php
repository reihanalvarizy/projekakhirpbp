<?php
session_start();

if(!isset($_SESSION['isLogin'])){
    header('location:login.php');
}

if(isset($_POST['hapus'])){
    $username = $_SESSION['user'];

    $koneksi = mysqli_connect('localhost','root', '', 'datatiga');
    $hapus = "DELETE FROM username WHERE username = '$username'";    

    mysqli_query($koneksi, $hapus);

    session_destroy();
    header('location:index.php');
}

if(isset($_POST['logout'])){
    session_destroy();
    header('location:login.php');
}

if (isset($_POST['ganti'])) {
        header('location:gantipw.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel ="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <h1>Welcome to Dashboard! 🎉</h1>
    <p>Selamat, Anda berhasil login!</p>
    
    <form action="dashboard.php" method="POST">
        <button type="submit" name="logout">Logout</button>
        <button type="submit" name="hapus">Hapus Akun</button>
        <button type="submit" name="ganti">Ganti Password</button>
    </form>
</body>
</html>