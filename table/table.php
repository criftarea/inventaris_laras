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
    $sql = mysqli_query($koneksi,"SELECT * FROM siswa");
    $data = $sql->fetch_assoc();
    ?>
    <!--TABLE-->
    <table border="2">
        <thead>
            <tr>
                <th>ID</th>
                <th>nama siswa</th>
                <th>kelas</th>
                <th>angkatan</th>
                <th>jurusan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $data['id'] ?></td>
                <td><?php echo $data['nama_siswa'] ?></td>
                <td><?php echo $data['kelas'] ?></td>
                <td><?php echo $data['angkatan'] ?></td>
                <td><?php echo $data['jurusan'] ?></td>
            </tr>
        </tbody>
    <br>
</body>
</html>