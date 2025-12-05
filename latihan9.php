<?php
$kategori = ["Makanan", "Minuman", "Pakan"];

echo "<h2>INPUT DATA BARANG</h2>";
echo "<form method='post'>";
echo "Nama Barang: <input type='text' name='nama_barang'><br><br>";

echo "Kategori: ";
foreach ($kategori as $item) {
    echo "<input type='radio' name='kategori' value='$item'> $item ";
}
echo "<br><br>";

echo "Kode Barang: <input type='text' name='kode_barang'><br><br>";
echo "Masa Pakai (hari): <input type='number' name='masa_pakai'><br><br>";
echo "Jumlah Stock: <input type='number' name='stock'><br><br>";
echo "<input type='submit' name='proses' value='PROSES'> ";
echo "</form>";

if (isset($_POST['proses'])) {
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $kode_barang = $_POST['kode_barang'];
    $stock = $_POST['stock'];
    $masa_pakai = $_POST['masa_pakai'];
    $harga_satuan = "";
    $nilai_persediaan = "";
    $lokasi_simpan = "";
    $risiko_barang = "";
    $tanggal_expired = "";

    $data_barang = [
        'nama_barang' => $nama_barang,
        'kategori' => $kategori,
        'kode_barang' => $kode_barang,
        'stock' => $stock,
        'harga_satuan' => $harga_satuan,
        'masa_pakai' => $masa_pakai,
        'lokasi_simpan' => $lokasi_simpan,
        'nilai_persediaan' => $nilai_persediaan,
        'risiko_barang' => $risiko_barang,
        'tanggal_expired' => $tanggal_expired
    ];

    echo "<h2>DATA PERSEDIAAN BARANG</h2>";
    echo "<table border='1'>";
    echo "<tr>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Kode Barang</th>
            <th>Stock</th>
            <th>Harga Satuan</th>
            <th>Masa Pakai</th>
            <th>Lokasi Simpan</th>
            <th>Nilai Persediaan</th>
            <th>Tanggal Expired</th>
          </tr>";
    
    echo "<tr>";
    echo "<td>".$data_barang['nama_barang']."</td>";
    echo "<td>".$data_barang['kategori']."</td>";
    echo "<td>".$data_barang['kode_barang']."</td>";
    echo "<td>".$data_barang['stock']."</td>";
    echo "<td>".$data_barang['harga_satuan']."</td>";
    echo "<td>".$data_barang['masa_pakai']." hari</td>";
    echo "<td>".$data_barang['lokasi_simpan']."</td>";
    echo "<td>".$data_barang['nilai_persediaan']."</td>";
    echo "<td>".$data_barang['tanggal_expired']."</td>";
    echo "</tr>";
    echo "</table>";
    echo "<h3>TOTAL PERSEDIAAN: </h3>";
}
?>