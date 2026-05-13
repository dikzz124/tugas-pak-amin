<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3><center>Daftar Buku Perpustakaan</center></h3>
    <p></p>
    <h3><center>SMK N 1 Sayung</center></h3>
    <a href="index.php?page=bukutambah">Tambah Buku</a>
    <table align="center" border="1">
        <tr>
            <td width="5%" align="center">No</td>
            <td width="10%" align="center">Id Peminjaman</td>
            <td width="30%" align="center">Judul</td>
            <td width="10%" align="center">Pengarang</td>
            <td width="25%" align="center">Penerbit</td>
            <td width="20%" align="center">Aksi</td>
        </tr>
        <?php
            include "../koneksi.php";
            $ambildata = mysqli_query($koneksi, "select * from tbl_buku");
            $nomor = 1;
                while ($tampildata = mysqli_fetch_array($ambildata)) {
        ?>
        <tr>
            <td> <?php echo $nomor++?></td>
            <td> <?php echo $tampildata['idbuku'] ?></td>
            <td> <?php echo $tampildata['judul'] ?></td>
            <td> <?php echo $tampildata['pengarang'] ?></td>
            <td> <?php echo $tampildata['penerbit'] ?></td>
            <td align="center">
                <a href="../admin/index.php?page=bukuubah&idbuku=<?php echo $tampildata['idbuku'];?>">Edit</a>
                <a href="halaman/bukuhapus.php?idbuku=<?php echo $tampildata['idbuku'];?>" onclick="return confirm('Apa anda yakin akan menghapus data buku')">Delete</a>
            </td>
        </tr>
        <?php
            }
        ?>    
    </table>
</body>
</html>