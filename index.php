<?php include 'koneksi.php'; ?>
<a href="tambah.php">Tambah Data</a>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Prodi/Jurusan</th>
        <th>Kode Prodi</th>
        <th>Status</th>
        <th>Jenjang</th>
        <th>Kaprodi</th>
        <th>Fakultas</th>
        <th>Aksi</th>
    </tr>
    <?php
    $result = mysqli_query($koneksi, "SELECT * FROM prodi");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>$row[id]</td>
                <td>$row[prodi_jurusan]</td>
                <td>$row[kode_prodi]</td>
                <td>$row[status]</td>
                <td>$row[jenjang]</td>
                <td>$row[kaprodi]</td>
                <td>$row[fakultas]</td>
                <td>
                    <a href='edit.php?id=$row[id]'>Edit</a> | 
                    <a href='hapus.php?id=$row[id]'>Hapus</a>
                </td>
              </tr>";
    }
    ?>
</table>