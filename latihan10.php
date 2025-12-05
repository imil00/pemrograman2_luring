<?php
$barang = [
    ["kode" => "1001", "nama" => "glotex 2 kg", "harga_pokok" => 65000, "harga_jual" => 75000, "stok" => 12],
    ["kode" => "1002", "nama" => "sarung tangan batik", "harga_pokok" => 3000, "harga_jual" => 5000, "stok" => 12],
    ["kode" => "1003", "nama" => "sekop", "harga_pokok" => 85000, "harga_jual" => 1000000, "stok" => 10],
    ["kode" => "1004", "nama" => "kikir", "harga_pokok" => 15000, "harga_jual" => 20000, "stok" => 6],
    ["kode" => "1005", "nama" => "pahat beton", "harga_pokok" => 35000, "harga_jual" => 50000, "stok" => 8],
    ["kode" => "1006", "nama" => "glotek 5 kg", "harga_pokok" => 100000, "harga_jual" => 120000, "stok" => 10]
];

$hasil = [];
if (isset($_GET['cari'])) {
    $namaCari = ($_GET['nama']);
    foreach ($barang as $b) {
        if (strpos(($b['nama']), $namaCari) !== false) {
            $hasil[] = $b;
        }
    }
} else {
    $hasil = $barang;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan10 - Pencarian Data Barangg</title>
</head>
<body>

<h2>Pencarian Data Barang </h2>
<form method="get">
    <label>Nama Barang: </label>
    <input type="text" name="nama" placeholder="Masukkan nama barang..." value="<?= isset($_GET['nama']) ? $_GET['nama'] : '' ?>">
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

    <?php if (count($hasil) > 0): ?>
        <?php foreach ($hasil as $b): ?>
        <tr>
            <td><?= $b['kode'] ?></td>
            <td><?= $b['nama'] ?></td>
            <td><?= $b['harga_pokok'] ?></td>
            <td><?= $b['harga_jual'] ?></td>
            <td><?= $b['stok'] ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" align="center">Data tidak ditemukan</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>