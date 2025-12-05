<html>
<head><title>Tugas - Form Data Siswa</title></head>
<body>
<h2>Input Data Siswa</h2>

<form method="post" action="">
    Nama : <input type="text" name="nama"><br><br>
    NIS : <input type="text" name="nis"><br><br>
    Kelas :
    <select name="kelas">
        <option value="X">X</option>
        <option value="XI">XI</option>
        <option value="XII">XII</option>
    </select><br><br>

    Jenis Kelamin :
    <input type="radio" name="jk" value="Laki-laki"> Laki-laki
    <input type="radio" name="jk" value="Perempuan"> Perempuan<br><br>

    Jurusan :
    <select name="jurusan">
        <option value="RPL">RPL</option>
        <option value="TKJ">TKJ</option>
        <option value="MM">MM</option>
    </select><br><br>

    Nilai : <input type="text" name="nilai"><br><br>
    <input type="submit" value="Simpan">
</form>

<?php
error_reporting(0);
$nama = $_POST['nama'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$jk = $_POST['jk'];
$jurusan = $_POST['jurusan'];
$nilai = $_POST['nilai'];

echo "<h3>Hasil Input Data Siswa</h3>";
echo "Nama : $nama <br>";
echo "NIS : $nis <br>";
echo "Kelas : $kelas <br>";
echo "Jenis Kelamin : $jk <br>";
echo "Jurusan : $jurusan <br>";
echo "Nilai : $nilai";
?>
</body>
</html>
