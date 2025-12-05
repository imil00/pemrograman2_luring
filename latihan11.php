<?php
$con = mysqli_connect("localhost", "root", "", "db_pemrog");
if (!$con) {
    die("Could not connect: " . mysqli_error($con));
}

if (isset($_GET['cari'])) {
    $namaCari = $_GET['nama'];
    $sql = "select * from barang where nama like '%$namaCari%'";
} else {
    $sql = "select * from barang";
}
$hasil = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan11 - Pencarian Data Barang</title>
</head>
<body>
<h2>Pencarian Data Barang</h2>

<form method="get">
    Nama Barang:
    <input type="text" name="nama" value="<?= isset($_GET['nama']) ? $_GET['nama'] : '' ?>">
    <input type="submit" name="cari" value="Cari">
</form>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Harga Pokok</th>
        <th>Harga Jual</th>
        <th>Stok</th>
    </tr>

<?php
if (mysqli_num_rows($hasil) > 0) {

    while ($data = mysqli_fetch_array($hasil)) {
        echo "<tr>";
        echo "<td>{$data['kode']}</td>";
        echo "<td>{$data['nama']}</td>";
        echo "<td>{$data['harga_pokok']}</td>";
        echo "<td>{$data['harga_jual']}</td>";
        echo "<td>{$data['stok']}</td>";
        echo "</tr>";
    }

} else {
    echo "<tr><td colspan='5' align='center'>Data tidak ditemukan</td></tr>";
}
?>

</table>

</body>
</html>
