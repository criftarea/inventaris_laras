<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <!-- Panggilan Data -->
    <?php
    $sql = mysqli_query($koneksi,"SELECT * FROM akun");
    $data = $sql->fetch_assoc();
    ?>
   
    <!-- LOGIN -->

    <form action="proses.php" method="POST">
        <center>
            <label>ID</label>
            <input type="text" name="user">
            <br><br>
            <label>Password</label>
            <input type="password" name="pass">
            <br><br>
            <button type="submit" name="login">SIMPAN</button>
        </center>
    </form>
</body>
</html>