<?php
$id = $_GET['id'];
$sql = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$data = $sql->fetch_assoc();
?>

<form action="" method="post">
<label for="">Nama Siswa</label>
<input type="text" name="nama_siswa" value="<?php echo $data['nama_siswa'] ?>">
<label for="">Kelas</label>
<input type="text" name="kelas" value="<?php echo $data ['kelas'] ?>">
<label for="">Jurusan</label>
<input type="text" name="jurusan" value="<?php echo $data ['jurusan'] ?>">
<label for="">Angkatan</label>
<input type="text" name="angkatan" value="<?php echo $data ['angkatan'] ?>"><br>
<button type="submit" name="ubah">ubah</button>
</form>

<?php
$nama_siswa = $_POST['nama_siswa'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];
$angkatan = $_POST['angkatan'];
$ubah = $_POST['ubah'];

if (isset($ubah)) {
    $sql = mysqli_query($koneksi, "UPDATE siswa SET nama_siswa='$nama_siswa',
    kelas='$kelas', jurusan='$jurusan', angkatan='$angkatan' WHERE id='$id' ");

     if ($sql) {
        header('location:?page=account');
     }else{
        header('location:?page=account&aksi=ubah');
    }
}
?>