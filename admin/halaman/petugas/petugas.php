<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas</title>
</head>
<body>
    <h3 align="center">Daftar Petugas</h3>
    <h3 align="center">SMK N 1 Sayung</h3>

    <a href="index.php?page=petugastambah"> + Tambah Petugas</a>

    <table align="center" border="1">
        <tr align="center">
            <td>No</td>
            <td>ID petugas</td>
            <td>Nama Petugas</td>
            <td>No.HP</td>
            <td>Username</td>
            <td>Password</td>
            <td>Aksi</td>
        </tr>

        <?php
        include "../koneksi.php";
        $data = mysqli_query($koneksi, "SELECT * FROM tbl_petugas");
        $no = 1;

        while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['idpetugas'] ?></td>
            <td><?= $d['namapetugas'] ?></td>
            <td><?= $d['hp'] ?></td>
            <td><?= $d['username'] ?></td>
            <td><?= $d['password'] ?></td>
            <td>
                <a href="index.php?page=petugasubah&idpetugas=<?= $d['idpetugas'] ?>">Edit</a> 
                <a href="halaman/petugas/petugashapus.php?idpetugas=<?= $d['idpetugas'] ?>" onclick="return confirm('Yakin hapus?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>