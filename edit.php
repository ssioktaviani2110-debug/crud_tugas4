<?php include 'koneksi.php'; 
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM prodi WHERE id='$_GET[id]'"));
?>

<form method="post">
    <input type="text" name="prodi_jurusan" value="<?= $data['prodi_jurusan'] ?>"><br>
    <input type="text" name="kode_prodi" value="<?= $data['kode_prodi'] ?>"><br>
    <select name="status">
        <option value="aktif" <?= $data['status']=='aktif'?'selected':'' ?>>Aktif</option>
        <option value="tidak aktif" <?= $data['status']=='tidak aktif'?'selected':'' ?>>Tidak Aktif</option>
    </select><br>
    <input type="text" name="jenjang" value="<?= $data['jenjang'] ?>"><br>
    <input type="text" name="kaprodi" value="<?= $data['kaprodi'] ?>"><br>
    <input type="text" name="fakultas" value="<?= $data['fakultas'] ?>"><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $sql = "UPDATE prodi SET 
            prodi_jurusan='$_POST[prodi_jurusan]',
            kode_prodi='$_POST[kode_prodi]',
            status='$_POST[status]',
            jenjang='$_POST[jenjang]',
            kaprodi='$_POST[kaprodi]',
            fakultas='$_POST[fakultas]'
            WHERE id='$_GET[id]'";
    mysqli_query($koneksi, $sql);
    echo "Data berhasil diupdate! <a href='index.php'>Kembali</a>";
}
?>