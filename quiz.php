<?php
$data = [
    ["pembeli"=>"Rina",  "bunga"=>"Anggrek",     "jumlah"=>10,  "jarak"=>4],
    ["pembeli"=>"Budi",  "bunga"=>"Mawar",       "jumlah"=>20, "jarak"=>8],
    ["pembeli"=>"Sari",  "bunga"=>"Sedap Malam", "jumlah"=>30, "jarak"=>18],
    ["pembeli"=>"Andi",  "bunga"=>"Mawar",       "jumlah"=>40,  "jarak"=>0],
    ["pembeli"=>"Dewi",  "bunga"=>"Anggrek",     "jumlah"=>50, "jarak"=>12]
];

echo "<h3>DAFTAR PENJUALAN BUNGA</h3>";
echo "<h4>PT. PAMULANG FLORIST</h4>";
echo "=====================================================================================================<br>";
echo "No | Nama Pembeli | Nama Bunga | Harga/Tangkai | Jumlah Beli | Kirim (Ya/Tidak) | Ongkir | Diskon | Total Bayar<br>";
echo "=====================================================================================================<br>";

$no = 1;
$total_semua = 0;
$total_diskon = 0;

foreach($data as $jual){
    $pembeli = $jual["pembeli"];
    $bunga   = $jual["bunga"];
    $jumlah  = $jual["jumlah"];
    $jarak   = $jual["jarak"];
    
    if($bunga=="Anggrek"){
        $harga = 10000;
    }else if($bunga=="Mawar"){
        $harga = 8000;
    }else{
        $harga = 5000;
    }
    
    $subtotal = $harga * $jumlah;
    
    $diskon = 0;
    if($subtotal >= 1000000){
        $diskon = $subtotal * 0.05;
    }else if($subtotal >= 500000){
        $diskon = $subtotal * 0.02;
    }
    
    $ongkir = 0;
    $kirim = "Tidak";
    if($jarak > 0){
        $kirim = "Ya";
        if($jarak > 15){
            $ongkir = 50000;
        }else if($jarak >= 5){
            $ongkir = 20000;
        }
    }
    
    $total_bayar = $subtotal - $diskon + $ongkir;
    $total_semua = $total_semua + $total_bayar;
    $total_diskon = $total_diskon + $diskon;
    
    echo $no." | ".$pembeli." | ".$bunga." | Rp ".$harga." | ".$jumlah." | ".$kirim." | Rp ".$ongkir." | Rp ".$diskon." | Rp ".$total_bayar."<br>";
    $no++;
}

echo "=====================================================================================================<br>";
echo "TOTAL PENDAPATAN : Rp ".$total_semua."<br>";
echo "TOTAL DISKON     : Rp ".$total_diskon."<br>";
?>
