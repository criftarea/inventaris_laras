<?php
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $sql = mysqli_query($koneksi, "SELECT * FROM akun WHERE username='$user' AND password='$pass'");

    $ketemu = $sql ->num_rows; //$ketemu = 1

    if ($ketemu >= 1) {
        header("location:index.php");
    } else {
        header("location:login.php");
    }
}
?>