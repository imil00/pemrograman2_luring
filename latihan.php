<?php
session_start();
if (!isset($_SESSION['peserta'])) {
    $_SESSION['peserta'] = [];
}
$peserta = $_SESSION['peserta'];


if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $sekolah = $_POST['sekolah'];
    $alamat = $_POST['alamat'];
    $email = $_POST['email'];
    $lomba = $_POST['lomba'];
    $kategori = $_POST['kategori'];
    $tingkat = $_POST['tingkat'];
    $daftar_nama = $_POST['daftar_nama'];
    $status_bayar = isset($_POST['bayar']) ? "Lunas" : "Belum";


    $biaya = ($kategori == "Perorangan") ? 100000 : 150000;

    $anggota = explode(",", $daftar_nama);
    $p1 = trim($anggota[0] ?? "");
    $p2 = trim($anggota[1] ?? "");
    $p3 = trim($anggota[2] ?? "");


    if ($lomba == "Desain Web") $kode = "DW";
    elseif ($lomba == "Desain Poster") $kode = "DS";
    elseif ($lomba == "Robotik") $kode = "RB";
    else $kode = "AN";

    $urutan = str_pad(count($peserta) + 1, 3, "0", STR_PAD_LEFT);
    $no = strtoupper($kode . "-" . $tingkat . "-" . $urutan);

    $peserta[] = [
        "nama" => $nama,
        "sekolah" => $sekolah,
        "alamat" => $alamat,
        "email" => $email,
        "lomba" => $lomba,
        "kategori" => $kategori,
        "tingkat" => $tingkat,
        "p1" => $p1,
        "p2" => $p2,
        "p3" => $p3,
        "biaya" => $biaya,
        "status" => $status_bayar,
        "no_peserta" => $no
    ];

    $_SESSION['peserta'] = $peserta; // simpan ke session
}

// ====================
// HITUNG STATISTIK
// ====================
$jumlahPeserta = count($peserta);
$jmlPerorangan = 0;
$jmlGroup = 0;
$sudahBayar = 0;
$belumBayar = 0;
$totalBayar = 0;

foreach ($peserta as $p) {
    if ($p['kategori'] == 'Perorangan') $jmlPerorangan++;
    if ($p['kategori'] == 'Group') $jmlGroup++;
    if ($p['status'] == 'Lunas') $sudahBayar++;
    if ($p['status'] == 'Belum') $belumBayar++;
    $totalBayar += $p['biaya'];
}

if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Lomba - Computer Competition</title>
</head>
<body>
<h2>PENDAFTARAN LOMBA - COMPUTER COMPETITION</h2>
<p>Programmer by Sri Yanti</p>
<hr>

<h3>PENDAFTARAN</h3>
<form method="post">
    Nama Pendaftar : <input type="text" name="nama" required><br><br>
    Nama Sekolah : <input type="text" name="sekolah" required><br><br>
    Alamat : <input type="text" name="alamat" required><br><br>
    Email : <input type="text" name="email" required><br><br>
    Jenis Lomba :
    <select name="lomba">
        <option value="Desain Web">Desain Web</option>
        <option value="Desain Poster">Desain Poster</option>
        <option value="Robotik">Robotik</option>
        <option value="Animasi">Animasi</option>
    </select><br><br>

    Kategori :
    <input type="radio" name="kategori" value="Perorangan" required>Perorangan
    <input type="radio" name="kategori" value="Group">Group<br><br>

    Tingkat :
    <input type="radio" name="tingkat" value="SD" required>SD
    <input type="radio" name="tingkat" value="SMP">SMP
    <input type="radio" name="tingkat" value="SMA">SMA<br><br>

    Nama Peserta (pisah dengan koma jika group): <br>
    <input type="text" name="daftar_nama" size="40" required><br><br>

    Pembayaran : <input type="checkbox" name="bayar" value="1"> Bayar<br><br>
    <input type="submit" name="simpan" value="SIMPAN">
    <input type="submit" name="reset" value="RESET DATA">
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
    <th>Peserta1</th>
    <th>Peserta2</th>
    <th>Peserta3</th>
    <th>Biaya</th>
    <th>Status Bayar</th>
    <th>No Peserta</th>
</tr>

<?php
if (!empty($peserta)) {
    foreach ($peserta as $p) {
        if ($p['status'] == 'Lunas') { // hanya tampil jika sudah bayar
            echo "<tr>
                <td>{$p['nama']}</td>
                <td>{$p['sekolah']}</td>
                <td>{$p['alamat']}</td>
                <td>{$p['email']}</td>
                <td>{$p['lomba']}</td>
                <td>{$p['kategori']}</td>
                <td>{$p['tingkat']}</td>
                <td>{$p['p1']}</td>
                <td>{$p['p2']}</td>
                <td>{$p['p3']}</td>
                <td>{$p['biaya']}</td>
                <td>{$p['status']}</td>
                <td>{$p['no_peserta']}</td>
            </tr>";
        }
    }
}
?>
</table>

<hr>
<h3>STATISTIK DATA PESERTA</h3>
<table border="1" cellpadding="5" cellspacing="0">
<tr><td>Jumlah Peserta</td><td><?php echo $jumlahPeserta; ?></td></tr>
<tr><td>Jumlah Perorangan</td><td><?php echo $jmlPerorangan; ?></td></tr>
<tr><td>Jumlah Group</td><td><?php echo $jmlGroup; ?></td></tr>
<tr><td>Sudah Bayar</td><td><?php echo $sudahBayar; ?></td></tr>
<tr><td>Belum Bayar</td><td><?php echo $belumBayar; ?></td></tr>
<tr><td>Total Bayar</td><td><?php echo "Rp " . number_format($totalBayar, 0, ',', '.'); ?></td></tr>
</table>

</body>
</html>
