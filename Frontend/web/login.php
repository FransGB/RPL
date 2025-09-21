<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_dosen = $_POST['id_dosen'];
    $password = $_POST['password'];

    $query = "SELECT * FROM dosen WHERE id_dosen = '$id_dosen' AND password = PASSWORD('$password')";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $dosen = mysqli_fetch_assoc($result);
        $_SESSION['id_dosen'] = $dosen['id_dosen'];
        $_SESSION['nama_dosen'] = $dosen['nama_dosen'];
        header('Location: dashboard_dosen.php');
    } else {
        $error = "ID atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Dosen</title>
</head>
<body>
    <h2>Login Dosen Pembimbing</h2>
    <form method="POST">
        ID Dosen: <input type="text" name="id_dosen" required><br>
        Password: <input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
    <?php if (isset($error)) { echo "<p>$error</p>"; } ?>
</body>
</html>
