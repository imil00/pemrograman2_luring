<?php
$conn = mysqli_connect("localhost", "root", "", "db_mhs");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$nama = "";
$nim = "";

if (isset($_POST['cari'])) {
    $nim = $_POST['nim'];

    $sql = "SELECT * FROM mahasiswa WHERE nim='$nim'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $nama = $row['nama'];
        $nim = $row['nim'];
    } else {
        echo "<script>alert('Data tidak ditemukan');</script>";
    }
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];

    $sql_update = "UPDATE mahasiswa SET nama='$nama' WHERE nim='$nim'";
    mysqli_query($conn, $sql_update);

    echo "<script>alert('Data berhasil diupdate');</script>";
}
?>

<h2>FORM CARI & UPDATE MAHASISWA</h2>

<form method="post">
    NIM: <input type="text" name="nim" value="<?php echo $nim; ?>"><br><br>

    Nama: <input type="text" name="nama" value="<?php echo $nama; ?>"><br><br>

    <button type="submit" name="cari">CARI</button>
    <button type="submit" name="update">UPDATE</button>
</form>
