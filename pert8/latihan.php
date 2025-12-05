<?php
include "db.php";

if (isset($_POST['simpan'])) {
    $id_mhs = $_POST['id_mhs'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $matkul = $_POST['matkul'];
    $nilai = $_POST['nilai'];

    $sql = "INSERT INTO tbl_mhs (id_mhs, nama, kelas, matkul, nilai)
            VALUES ('$id_mhs', '$nama', '$kelas', '$matkul', '$nilai')";

    if (mysqli_query($con, $sql)) {
        echo "<p style='color:green;'>Data berhasil disimpan!</p>";
    } else {
        echo "<p style='color:red;'>Gagal menyimpan data: " . mysqli_error($con) . "</p>";
    }

    mysqli_close($con);
}
?>

<!-- Form Input -->
<h2>Input Data Mahasiswa</h2>
<form method="post" action="">
    <table>
        <tr>
            <td>NIM</td>
            <td><input type="text" name="id_mhs" required></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama" required></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="kelas" required></td>
        </tr>
        <tr>
            <td>Mata Kuliah</td>
            <td><input type="text" name="matkul" required></td>
        </tr>
        <tr>
            <td>Nilai</td>
            <td><input type="number" name="nilai" min="0" max="100" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" name="simpan">SIMPAN</button></td>
        </tr>
    </table>
</form>
