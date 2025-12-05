<?php
echo "DATA PENJUALAN BARANG\n";
echo "----------------------------------------------\n";
echo "Nama Barang | Harga | Jumlah | Jumlah Bayar\n";
echo "----------------------------------------------\n";

$harga1 = 17500; $jumlah1 = 2; $total1 = $harga1 * $jumlah1;
$harga2 = 30000; $jumlah2 = 5; $total2 = $harga2 * $jumlah2;
$harga3 = 70000; $jumlah3 = 1; $total3 = $harga3 * $jumlah3;
$harga4 = 22300; $jumlah4 = 3; $total4 = $harga4 * $jumlah4;

echo "Buku       | $harga1 | $jumlah1 | $total1\n";
echo "Mouse      | $harga2 | $jumlah2 | $total2\n";
echo "Flashdisk  | $harga3 | $jumlah3 | $total3\n";
echo "Pulpen     | $harga4 | $jumlah4 | $total4\n";

$total_semua = $total1 + $total2 + $total3 + $total4;
echo "----------------------------------------------\n";
echo "Total Bayar: $total_semua\n";
?>
