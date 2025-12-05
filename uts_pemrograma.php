<?php
$data_peserta = [];

$topics = [
    'AI'  => 'Artificial Intelligence (3 November 2025)',
    'ML'  => 'Machine Learning (4 November 2025)',
    'BIG' => 'Big Data Mining (6 November 2025)',
];

$rates = [
    'peneliti'  => 75000,
    'dosen'     => 100000,
    'mahasiswa' => 150000,
    'umum'      => 150000,
];

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'];
    $profesi = $_POST['profesi'];
    $instansi = $_POST['instansi'];
    $topik_pilihan = $_POST['topik'];
    $pembayaran = $_POST['pembayaran'];
    $biaya = count($topik_pilihan) * $rates[$profesi];
    $rand = rand(100, 999);
    $no_registrasi = "SN-$rand";
    $kode_topik = implode(', ', $topik_pilihan);
    $status = ($pembayaran == "Bayar") ? "Lunas" : "Belum";

    $data_peserta[] = [
        "no_registrasi" => $no_registrasi,
        "nama" => $nama,
        "profesi" => $profesi,
        "instansi" => $instansi,
        "topik" => $kode_topik,
        "biaya" => $biaya,
        "status" => $status,
        "hadir" => "Tidak Hadir",
        "sertifikat" => "Tidak Ada"
    ];
}
if (isset($_POST['hadir'])) {
    $no_reg_hadir = $_POST['no_reg_hadir'];
    $kehadiran = $_POST['kehadiran'];
    $sertifikat = $_POST['sertifikat'];
    
    foreach ($data_peserta as &$peserta) {
        if ($peserta['no_registrasi'] == $no_reg_hadir) {
            $peserta['hadir'] = $kehadiran;
            if ($kehadiran == "Hadir") {
                $peserta['sertifikat'] = $sertifikat;
            } else {
                $peserta['sertifikat'] = "Tidak Ada";
            }
        }
    }
}

$jumlah_peserta = count($data_peserta);
$peneliti = 0;
$dosen = 0;
$mahasiswa = 0;
$umum = 0;
$hadir = 0;
$lunas = 0;
$belum_bayar = 0;
$total_biaya = 0;

foreach ($data_peserta as $p) {
    if ($p['profesi'] == "peneliti") $peneliti++;
    if ($p['profesi'] == "dosen") $dosen++;
    if ($p['profesi'] == "mahasiswa") $mahasiswa++;
    if ($p['profesi'] == "umum") $umum++;
    if ($p['hadir'] == "Hadir") $hadir++;
    if ($p['status'] == "Lunas") $lunas++;
    if ($p['status'] == "Belum") $belum_bayar++;
    $total_biaya += $p['biaya'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PENDAFTARAN SEMINAR NASIONAL</title>
</head>
<body>
<h2 align="center">PENDAFTARAN SEMINAR NASIONAL</h2>
<h3 align="center">UNIVERSITAS PAMULANG</h3>
<p align="center">Programmer by Sri Yanti</p>
<hr>
<h3>FORM PENDAFTARAN SEMINAR</h3>
<form method="post">
    Nama Peserta: <input type="text" name="nama" required><br><br>
    Profesi: 
    <select name="profesi" required>
        <option value="pilih">== Pilih ==</option>
        <option value="peneliti">Peneliti</option>
        <option value="dosen">Dosen</option>
        <option value="mahasiswa">Mahasiswa</option>
        <option value="umum">Umum</option>
    </select><br><br>
    
    Instansi: <input type="text" name="instansi" required><br><br>
    
    Topik Seminar:<br>
    <?php foreach ($topics as $code => $title): ?>
        <input type="checkbox" name="topik[]" value="<?= $code ?>"> <?= $title ?><br>
    <?php endforeach; ?>
    <br>
    
    Pembayaran:
    <input type="radio" name="pembayaran" value="Bayar" required> Bayar (Lunas)
    <input type="radio" name="pembayaran" value="Belum" required> Belum Bayar<br><br>
    
    <input type="submit" name="daftar" value="Daftar">
</form>

<hr>

<h3>FORM KEHADIRAN SEMINAR</h3>
<form method="post">
    No. Registrasi: <input type="text" name="no_reg_hadir" required>
    
    Kehadiran:
    <input type="radio" name="kehadiran" value="Hadir" required> Hadir
    <input type="radio" name="kehadiran" value="Tidak Hadir" required> Tidak Hadir<br><br>
    
    Sertifikat:
    <input type="radio" name="sertifikat" value="Diambil"> Diambil
    <input type="radio" name="sertifikat" value="Dikirim"> Dikirim<br><br>
    
    <input type="submit" name="hadir" value="Simpan Kehadiran">
</form>

<hr>

<h3>DATA PESERTA SEMINAR</h3>
<table border="1">
    <tr>
        <th>No. Registrasi</th>
        <th>Nama Peserta</th>
        <th>Profesi</th>
        <th>Instansi</th>
        <th>Topik</th>
        <th>Biaya</th>
        <th>Status Bayar</th>
        <th>Kehadiran</th>
        <th>Sertifikat</th>
    </tr>
    
    <?php foreach ($data_peserta as $p): ?>
    <tr>
        <td><?= $p['no_registrasi'] ?></td>
        <td><?= $p['nama'] ?></td>
        <td><?= ucfirst($p['profesi']) ?></td>
        <td><?= $p['instansi'] ?></td>
        <td><?= $p['topik'] ?></td>
        <td>Rp <?= number_format($p['biaya'], 0, ',', '.') ?></td>
        <td><?= $p['status'] ?></td>
        <td><?= $p['hadir'] ?></td>
        <td><?= $p['sertifikat'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="statistik">
    <h3>STATISTIK PESERTA</h3>
    Jumlah Peserta: <?= $jumlah_peserta ?><br>
    Jumlah Peneliti: <?= $peneliti ?><br>
    Jumlah Dosen: <?= $dosen ?><br>
    Jumlah Mahasiswa: <?= $mahasiswa ?><br>
    Jumlah Peserta Umum: <?= $umum ?><br>

</div>

</body>
</html>