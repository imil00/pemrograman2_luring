<?php
$data_seminar = [];

if (isset($_POST['daftar'])) {
    $nama_peserta = $_POST['nama_peserta'];
    $profesi = $_POST['profesi'];
    $kategori = $_POST['kategori'];
    $tingkat = $_POST['tingkat'];
    $no_registrasi = $_POST['no_registrasi'];
    $nama_peserta = $_POST['nama_peserta'];
    $instansi = $_POST['instansi'];
    $pembayaran = $_POST['pembayaran'];

    if ($kategori == "Perorangan") {
        $biaya = 100000;
    } else {
        $biaya = 150000;
    }

    if ($pembayaran == "Bayar") {
        $status = "Lunas";
    } else {
        $status = "Belum";
    }

    $kode = substr($jenis_lomba, 0, 2);
    $ting = substr($tingkat, 0, 2);
    $rand = rand(100, 999);
    $no_peserta = strtoupper("$kode-$ting-$rand");

    $data_peserta[] = [
        "nama_pendaftar" => $nama_pendaftar,
        "jenis_lomba" => $jenis_lomba,
        "kategori" => $kategori,
        "tingkat" => $tingkat,
        "nama_peserta" => $nama_peserta,
        "biaya" => $biaya,
        "status" => $status,
        "no_peserta" => $no_peserta
    ];
}

if (isset($_POST['bayar'])) {
    $email_bayar = $_POST['email_bayar'];
    $jenis_bayar = $_POST['jenis_bayar'];

    foreach ($data_peserta as &$peserta) {
        if ($peserta['email'] == $email_bayar && $peserta['jenis_lomba'] == $jenis_bayar) {
            $peserta['status'] = "Lunas";
        }
    }
}

$jumlah_peserta = count($data_peserta);
$perorangan = 0;
$group = 0;
$sudah_bayar = 0;
$belum_bayar = 0;
$total_bayar = 0;

foreach ($data_peserta as $p) {
    if ($p['kategori'] == "Perorangan") $perorangan++;
    else $group++;

    if ($p['status'] == "Lunas") $sudah_bayar++;
    else $belum_bayar++;

    $total_bayar += $p['biaya'];
}
?>

<h2 align="center">PENDAFTARAN LOMBA - COMPUTER COMPETITION</h2>
<p align="center">Programmer by Sri Yanti</p>
<hr>

<h3>FORM PENDAFTARAN</h3>
<form method="post">
    Nama Pendaftar: <input type="text" name="nama_pendaftar" required><br><br>
    Nama Sekolah: <input type="text" name="nama_sekolah" required><br><br>
    Alamat: <input type="text" name="alamat" required><br><br>
    Email: <input type="email" name="email" required><br><br>

    Jenis Lomba: 
    <select name="jenis_lomba">
        <option>Desain Web</option>
        <option>Desain Poster</option>
        <option>Robotik</option>
        <option>Animasi</option>
    </select><br><br>

    Kategori Lomba:
    <input type="radio" name="kategori" value="Perorangan" required>Perorangan
    <input type="radio" name="kategori" value="Group" required>Group<br><br>

    Tingkat:
    <select name="tingkat">
        <option>SD</option>
        <option>SMP</option>
        <option>SMA/SMK/MA</option>
    </select><br><br>

    Nama Peserta: <input type="text" name="nama_peserta" required><br><br>
    Pembayaran:
    <input type="radio" name="pembayaran" value="Bayar" required>Bayar
    <input type="radio" name="pembayaran" value="Belum" required>Belum<br><br>

    <input type="submit" name="daftar" value="Daftar">
</form>

<hr>

<h3>FORM PEMBAYARAN</h3>
<form method="post">
    Email: <input type="email" name="email_bayar" required>
    Jenis Lomba: 
    <select name="jenis_bayar">
        <option>Desain Web</option>
        <option>Desain Poster</option>
        <option>Robotik</option>
        <option>Animasi</option>
    </select>
    <input type="submit" name="bayar" value="Bayar">
</form>

<hr>

<h3>DATA PESERTA LOMBA</h3>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Nama Pendaftar</th>
    <th>Nama Sekolah</th>
    <th>Alamat</th>
    <th>Email</th>
    <th>Jenis Lomba</th>
    <th>Kategori</th>
    <th>Tingkat</th>
    <th>Nama Peserta</th>
    <th>Biaya</th>
    <th>Status</th>
    <th>No. Peserta</th>
</tr>

<?php
foreach ($data_peserta as $p) {
    if ($p['status'] == "Lunas") {
        echo "<tr>
                <td>{$p['nama_pendaftar']}</td>
                <td>{$p['nama_sekolah']}</td>
                <td>{$p['alamat']}</td>
                <td>{$p['email']}</td>
                <td>{$p['jenis_lomba']}</td>
                <td>{$p['kategori']}</td>
                <td>{$p['tingkat']}</td>
                <td>{$p['nama_peserta']}</td>
                <td>{$p['biaya']}</td>
                <td>{$p['status']}</td>
                <td>{$p['no_peserta']}</td>
              </tr>";
    }
}
?>
</table>

<br>
<h3>STATISTIK PESERTA</h3>
Jumlah Peserta: <?= $jumlah_peserta ?><br>
Perorangan: <?= $perorangan ?><br>
Group: <?= $group ?><br>
Sudah Bayar: <?= $sudah_bayar ?><br>
Belum Bayar: <?= $belum_bayar ?><br>
Total Biaya: Rp <?= number_format($total_bayar, 0, ',', '.') ?><br>
