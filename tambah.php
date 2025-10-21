<?php include 'koneksi.php'; ?>

<form method="post">
    <input type="text" name="prodi_jurusan" placeholder="Prodi/Jurusan" required><br>
    <input type="text" name="kode_prodi" placeholder="Kode Prodi" required><br>
    <select name="status">
        <option value="aktif">Aktif</option>
        <option value="tidak aktif">Tidak Aktif</option>
    </select><br>
    <input type="text" name="jenjang" placeholder="Jenjang (S1/D3)" required><br>
    <input type="text" name="kaprodi" placeholder="Kaprodi" required><br>
    <input type="text" name="fakultas" placeholder="Fakultas" required><br>
    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $sql = "INSERT INTO prodi (prodi_jurusan, kode_prodi, status, jenjang, kaprodi, fakultas) 
            VALUES ('$_POST[prodi_jurusan]', '$_POST[kode_prodi]', '$_POST[status]', 
                    '$_POST[jenjang]', '$_POST[kaprodi]', '$_POST[fakultas]')";
    mysqli_query($koneksi, $sql);
    echo "Data berhasil disimpan! <a href='index.php'>Lihat Data</a>";
}
?>