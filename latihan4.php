<?php
$buku = [
    ["PB-01-2020", "Pemrograman Web", "Ahmad", "Erlangga", 2020, 300, "123456789", 10, 85000],
    ["AN-01-2019", "Algoritma Dasar", "Budi", "Gramedia", 2019, 250, "987654321", 5, 75000],
    ["SI-00-2021", "Sistem Informasi", "Citra", "Informatika", 2021, 400, "", 8, 90000],
    ["DB-01-2018", "Keamanan Komputer", "Dewi", "Andi Offset", 2018, 350, "456123789", 12, 80000],
    ["JK-00-2022", "Jaringan Komputer", "Eka", "Media Kita", 2022, 280, "", 6, 70000]
];

echo "<h2>KATALOG PERPUSTAKAAN</h2>";
echo "===============================================================================================================<br>";
echo "No | Kode Buku | Judul Buku | Penulis | Penerbit | Tahun | Halaman | ISBN | Jumlah | Harga | Nilai Buku<br>";
echo "===============================================================================================================<br>";

$no = 1;
foreach($buku as $data) {
    $kode = $data[0];
    $judul = $data[1];
    $penulis = $data[2];
    $penerbit = $data[3];
    $tahun = $data[4];
    $halaman = $data[5];
    $isbn = $data[6];
    $jumlah = $data[7];
    $harga = $data[8];
    $nilai = $jumlah * $harga;
    
    echo "$no | $kode | $judul | $penulis | $penerbit | $tahun | $halaman | $isbn | $jumlah | $harga | $nilai<br>";
    $no++;
}

echo "===============================================================================================================<br>";

echo "<h3>PENCARIAN BUKU</h3>";
$cari = "Pemrograman Web";
echo "Keyword: $cari<br>";
echo "Hasil Pencarian:<br>";

foreach($buku as $data) {
    if($data[1] == $cari) {
        echo "Ditemukan: $data[1] oleh $data[2]<br>";
    }
}
?>