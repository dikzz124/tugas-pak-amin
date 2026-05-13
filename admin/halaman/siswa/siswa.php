<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
</head>
<body>
    <h3 align="center">Daftar Siswa</h3>
    <h3 align="center">SMK N 1 Sayung</h3>

    <a href="index.php?page=siswatambah"> + Tambah Siswa</a>

    <table align="center" border="1">
        <tr align="center">
            <td>No</td>
            <td>ID Siswa</td>
            <td>NIS</td>
            <td>Nama</td>
            <td>Kelas</td>
            <td>Alamat</td>
            <td>HP</td>
            <td>Aksi</td>
        </tr>

        <?php
        include "../koneksi.php";
        $data = mysqli_query($koneksi, "SELECT * FROM tbl_siswa");
        $no = 1;

        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['idsiswa'] ?></td>
            <td><?= $d['nis'] ?></td>
            <td><?= $d['namasiswa'] ?></td>
            <td><?= $d['kelas'] ?></td>
            <td><?= $d['alamat'] ?></td>
            <td><?= $d['hp'] ?></td>
            <td>
                <a href="../admin/index.php?page=siswaubah&idsiswa=<?= $d['idsiswa'] ?>">Edit</a>
                <a href="halaman/siswa/siswahapus.php?idsiswa=<?= $d['idsiswa'] ?>" onclick="return confirm('Yakin hapus?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>