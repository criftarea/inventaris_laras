<form action="" method="post">
    <label for="">Nama Siswa</label>
    <input type="text" name="nama_siswa">
    <label for="">kelas</label>
    <input type="text" name="kelas" >
    <label for="">Jurusan</label>
    <input type="text" name="jurusan" >
    <label for="">Angkatan</label>
    <input type="text" name="angkatan" >
    <br>
    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
$nama_siswa = $_POST['nama_siswa'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];
$angkatan = $_POST['angkatan'];
$simpan = $_POST['simpan'];
 
if (isset($simpan)) {
    $sql = mysqli_query($koneksi, "INSERT INTO siswa VALUES ('','$nama_siswa', '$kelas', '$jurusan', '$angkatan')");

    if ($sql) {
        header('location:?page=account');
    }else {
        header('location:?page=account&aksi=tambah');
    }
}
?>