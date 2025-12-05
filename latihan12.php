<?php
$conn = mysqli_connect("localhost", "root", "", "db_persediaan");

$nama_barang = "";
$kategori = "";
$kode_barang = "";
$stock = "";
$masa_pakai = "";
$harga_satuan = "";
$nilai_persediaan = "";
$tanggal_expired = "";

$kategori_list = [];
$kategori_query = mysqli_query($conn, "SELECT kategori, harga_satuan FROM barang GROUP BY kategori");
while ($k = mysqli_fetch_assoc($kategori_query)) {
    $kategori_list[$k['kategori']] = $k['harga_satuan'];
}
if (isset($_POST['cari'])) {
    $nama_barang = $_POST['nama_barang'];
    $sql = "SELECT * FROM barang WHERE nama_barang='$nama_barang'";
    $q = mysqli_query($conn, $sql);
    $d = mysqli_fetch_array($q);
    if ($d) {
        $nama_barang      = $d['nama_barang'];
        $kategori         = $d['kategori'];
        $kode_barang      = $d['kode_barang'];
        $stock            = $d['stock'];
        $masa_pakai       = $d['masa_pakai'];
        $harga_satuan     = $d['harga_satuan'];
        $nilai_persediaan = $d['nilai_persediaan'];
        $tanggal_expired  = $d['tanggal_expired'];
    }
}
if (isset($_POST['proses'])) {
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $kode_barang = $_POST['kode_barang'];
    $stock       = $_POST['stock'];
    $masa_pakai  = $_POST['masa_pakai'];

    if (isset($kategori_list[$kategori])) {
        $harga_satuan = $kategori_list[$kategori];
    } else {
        if ($kategori=="Makanan") $harga_satuan=5000;
        elseif($kategori=="Minuman") $harga_satuan=6000;
        else $harga_satuan=15000;
    }

    $nilai_persediaan = $stock * $harga_satuan;
    $tanggal_expired = date("Y-m-d", strtotime("+$masa_pakai days"));

    $sql = "INSERT INTO barang (nama_barang, kategori, kode_barang, stock, harga_satuan, masa_pakai, nilai_persediaan, tanggal_expired)
            VALUES ('$nama_barang', '$kategori', '$kode_barang', '$stock', '$harga_satuan', '$masa_pakai', '$nilai_persediaan', '$tanggal_expired')";
    mysqli_query($conn, $sql);
}
if (isset($_POST['update'])) {
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $kode_barang = $_POST['kode_barang'];
    $stock       = $_POST['stock'];
    $masa_pakai  = $_POST['masa_pakai'];

    if (isset($kategori_list[$kategori])) {
        $harga_satuan = $kategori_list[$kategori];
    } else {
        if ($kategori=="Makanan") $harga_satuan=5000;
        elseif($kategori=="Minuman") $harga_satuan=6000;
        else $harga_satuan=15000;
    }

    $nilai_persediaan = $stock * $harga_satuan;
    $tanggal_expired = date("Y-m-d", strtotime("+$masa_pakai days"));

    $sql = "UPDATE barang SET 
            kategori='$kategori',
            kode_barang='$kode_barang',
            stock='$stock',
            masa_pakai='$masa_pakai',
            harga_satuan='$harga_satuan',
            nilai_persediaan='$nilai_persediaan',
            tanggal_expired='$tanggal_expired'
            WHERE nama_barang='$nama_barang'";
    mysqli_query($conn, $sql);
}
if (isset($_POST['hapus'])) {
    $nama_barang = $_POST['nama_barang'];
    $sql = "DELETE FROM barang WHERE nama_barang='$nama_barang'";
    mysqli_query($conn, $sql);

    $nama_barang = "";
    $kategori = "";
    $kode_barang = "";
    $stock = "";
    $masa_pakai = "";
    $harga_satuan = "";
    $nilai_persediaan = "";
    $tanggal_expired = "";
}
?>

<h2>INPUT DATA</h2>
<form method="post">
Nama Barang:
<input type="text" name="nama_barang" value="<?php echo $nama_barang; ?>">
<input type="submit" name="cari" value="CARI">
<br><br>
Kategori:
<?php
$default_kategori = ["Makanan","Minuman","Pakan"];
foreach ($default_kategori as $item) {
    $cek = ($kategori==$item)?"checked":"";
    echo "<input type='radio' name='kategori' value='$item' $cek> $item ";
}
?>
<br><br>
Kode Barang:
<input type="text" name="kode_barang" value="<?php echo $kode_barang; ?>">
<br><br>
Masa Pakai (hari):
<input type="number" name="masa_pakai" value="<?php echo $masa_pakai; ?>">
<br><br>
Jumlah Stock:
<input type="number" name="stock" value="<?php echo $stock; ?>">
<br><br>
<input type="submit" name="proses" value="PROSES">
<?php if($nama_barang!=""){ ?>
    <input type="submit" name="update" value="EDIT">
    <input type="submit" name="hapus" value="DELETE">
<?php } ?>
</form>

<hr>
<h2>DATA PERSEDIAAN</h2>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Kode Barang</th>
    <th>Stock</th>
    <th>Harga Satuan</th>
    <th>Masa Pakai</th>
    <th>Nilai Persediaan</th>
    <th>Tgl Expired</th>
</tr>
<?php
$sql = "SELECT * FROM barang";
$q = mysqli_query($conn, $sql);
$total = 0;
while($r = mysqli_fetch_array($q)){
    echo "<tr>";
    echo "<td>".$r['nama_barang']."</td>";
    echo "<td>".$r['kategori']."</td>";
    echo "<td>".$r['kode_barang']."</td>";
    echo "<td>".$r['stock']."</td>";
    echo "<td>".$r['harga_satuan']."</td>";
    echo "<td>".$r['masa_pakai']."</td>";
    echo "<td>".$r['nilai_persediaan']."</td>";
    echo "<td>".$r['tanggal_expired']."</td>";
    echo "</tr>";
    $total += intval($r['nilai_persediaan']);
}
?>
</table>

<br>
<b>Total Persediaan: <?php echo $total; ?></b>
