<?php
function rp($n){ return "Rp ".number_format($n,0,",","."); }

$harga_map = [
  "Anggrek" => 10000,
  "Mawar" => 8000,
  "Sedap Malam" => 5000
];

echo "<h2>DATA PENJUALAN BUNGA TOKO \"FLORIST\"</h2>";
echo "<form method='post'>";
echo "Nama Bunga : <select name='nama_bunga'>";
foreach($harga_map as $nb=>$h){ echo "<option value='$nb'>$nb</option>"; }
echo "</select><br><br>";

echo "Jumlah Beli : <input type='text' name='jumlah_beli'><br><br>";

echo "Kirim : <input type='radio' name='kirim' value='Ya'> Ya ";
echo "<input type='radio' name='kirim' value='Tidak'> Tidak<br><br>";

echo "Jarak : ";
echo "<input type='radio' name='jarak' value='0-5'> 0 - 5 Km ";
echo "<input type='radio' name='jarak' value='5-15'> 5 - 15 Km ";
echo "<input type='radio' name='jarak' value='>15'> > 15 Km<br><br>";

echo "<input type='submit' name='proses' value='PROSES'>";
echo "</form><br>";

if(isset($_POST['proses'])){
    $nama   = $_POST['nama_bunga'];
    $jumlah = (int)$_POST['jumlah_beli'];
    $kirim  = isset($_POST['kirim']) ? $_POST['kirim'] : "Tidak";
    $jarak  = isset($_POST['jarak']) ? $_POST['jarak'] : "0-5";

    $harga = $harga_map[$nama];
    $subtotal = $harga * $jumlah;

    $diskon = 0;
    if($subtotal >= 1000000) $diskon = 0.05 * $subtotal;
    else if($subtotal >= 500000) $diskon = 0.02 * $subtotal;

    $ongkir = 0;
    if($kirim=="Ya"){
        if($jarak=="0-5") $ongkir=20000;
        else if($jarak=="5-15") $ongkir=30000;
        else $ongkir=50000;
    }

    $total = $subtotal - $diskon + $ongkir;

    echo "<h3>TAMPIL DATA PENJUALAN</h3>";
    echo "<table border='1' cellpadding='6' cellspacing='0'>";
    echo "<tr><th>Nama Bunga</th><th>Harga/Tangkai</th><th>Jumlah Beli</th>
              <th>Diskon</th><th>Kirim</th><th>Jarak</th><th>Biaya Kirim</th><th>Total Bayar</th></tr>";

    echo "<tr>";
    echo "<td>$nama</td>";
    echo "<td>".rp($harga)."</td>";
    echo "<td>$jumlah</td>";
    echo "<td>".rp($diskon)."</td>";
    echo "<td>$kirim</td>";
    echo "<td>$jarak Km</td>";
    echo "<td>".rp($ongkir)."</td>";
    echo "<td><b>".rp($total)."</b></td>";
    echo "</tr>";
    echo "</table>";
}
?>
