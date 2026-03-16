<?php
$id = $_GET['id'];
$sql = mysqli_query($koneksi, "DELETE FROM siswa WHERE id='$id'");

if ($sql) {
    header('location:?page=account');
}else{
    header('location:?page=account&pesan=gagal');
}
?>