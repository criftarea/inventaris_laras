<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INDEX</title>
</head>
<body>
<ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="?page=about">About</a></li>
        <li><a href="?page=contact">Contact Us</a></li>
        <li><a href="?page=account">Account</a></li>
    </ul>

    <?php
    include 'koneksi.php';
    error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
    $page = $_GET['page'];
    $aksi = $_GET['aksi'];
    if ($page == 'account') {
        if ($aksi == ''){
            include "page/account/account.php";
        }else if($aksi == 'tambah'){
                    include "page/account/tambah.php";
        }else if($aksi == 'ubah'){
            include "page/account/ubah.php";
        }else if($aksi == 'hapus'){
            include "page/account/hapus.php";
        }
    }
    ?>
</body> 
</html>