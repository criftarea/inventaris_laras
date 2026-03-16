<a href="?page=account&aksi=tambah">Tambah Data</a>
<table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Jurusan</th>
            <th>Angkatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = mysqli_query($koneksi, "SELECT * FROM siswa");
        while ($data = $sql->fetch_assoc()){
        ?>
        <tr>
            <td><?php echo $data['id']?></td>
            <td><?php echo $data['nama_siswa']?></td>
            <td><?php echo $data['kelas']?></td>
            <td><?php echo $data['jurusan']?></td>
            <td><?php echo $data['angkatan']?></td>
            <td>
                <a href="?page=account&aksi=ubah&id=<?php echo $data ['id'] ?>">Ubah</a>

                <a href="?page=account&aksi=hapus&id=<?php echo $data ['id'] ?>">Hapus</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>