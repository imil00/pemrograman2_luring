<?php
session_start();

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

if (!isset($_SESSION['participants'])) {
    $_SESSION['participants'] = [];
    $_SESSION['nextReg']      = 1;
}

$alerts         = [];
$attendanceView = null;
$lastRegAttempt = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'register') {
    $nama      = trim($_POST['nama'] ?? '');
    $profesi   = $_POST['profesi'] ?? '';
    $instansi  = trim($_POST['instansi'] ?? '');
    $topicsSel = isset($_POST['topics']) ? array_values(array_intersect(array_keys($topics), $_POST['topics'])) : [];
    $paidFlag  = ($_POST['status_bayar'] ?? '') === 'lunas';

    if ($nama === '' || $instansi === '' || !isset($rates[$profesi]) || empty($topicsSel)) {
        $alerts[] = ['type' => 'error', 'text' => 'Lengkapi nama, profesi, instansi, dan topik yang dipilih.'];
    } else {
        $regNo    = sprintf('SN-%03d', $_SESSION['nextReg']++);
        $totalDue = count($topicsSel) * $rates[$profesi];

        $_SESSION['participants'][] = [
            'reg_no'            => $regNo,
            'nama'              => $nama,
            'profesi'           => $profesi,
            'instansi'          => $instansi,
            'topics'            => $topicsSel,
            'total'             => $totalDue,
            'status_pembayaran' => $paidFlag ? 'Lunas' : 'Belum',
            'hadir'             => false,
            'sertifikat'        => 'Tidak Ada',
        ];

        $alerts[] = ['type' => 'success', 'text' => "Pendaftaran berhasil. No. Registrasi Anda: {$regNo}"];
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'attendance') {
    $mode           = $_POST['mode'] ?? 'lookup';
    $regInput       = strtoupper(trim($_POST['reg_no'] ?? ''));
    $lastRegAttempt = $regInput;

    $index = null;
    foreach ($_SESSION['participants'] as $i => $p) {
        if ($p['reg_no'] === $regInput) {
            $index = $i;
            break;
        }
    }

    if ($index === null) {
        $alerts[] = ['type' => 'error', 'text' => 'No. registrasi tidak ditemukan.'];
    } else {
        if ($mode === 'save') {
            $hadir    = isset($_POST['hadir']) && $_POST['hadir'] === '1';
            $delivery = $_POST['sertifikat'] ?? ($_SESSION['participants'][$index]['sertifikat'] === 'Tidak Ada'
                ? 'Diambil'
                : $_SESSION['participants'][$index]['sertifikat']);

            if (!in_array($delivery, ['Diambil', 'Dikirim'], true)) {
                $delivery = 'Diambil';
            }

            $_SESSION['participants'][$index]['hadir']      = $hadir;
            $_SESSION['participants'][$index]['sertifikat'] = $hadir ? $delivery : 'Tidak Ada';

            $alerts[] = [
                'type' => $hadir ? 'success' : 'info',
                'text' => $hadir ? 'Kehadiran diperbarui. Sertifikat siap bagi peserta hadir.' : 'Peserta ditandai tidak hadir. Sertifikat tidak diberikan.'
            ];
        } else {
            $alerts[] = ['type' => 'info', 'text' => 'Data peserta ditemukan. Perbarui kehadiran atau sertifikat lalu simpan.'];
        }

        $attendanceView = $_SESSION['participants'][$index];
        $attendanceView['index'] = $index;
        $attendanceView['selected_certificate'] = $attendanceView['sertifikat'] === 'Tidak Ada'
            ? 'Diambil'
            : $attendanceView['sertifikat'];
    }
}


function joinTopics(array $topicKeys, array $topicCatalog): string
{
    $names = array_map(fn($key) => $topicCatalog[$key] ?? $key, $topicKeys);
    return implode(', ', $names);
}

function formatCurrency(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}


$totals = [
    'peserta_hadir' => 0,
    'peneliti'      => 0,
    'dosen'         => 0,
    'mahasiswa'     => 0,
    'umum'          => 0,
];

foreach ($_SESSION['participants'] as $row) {
    if ($row['hadir']) {
        $totals['peserta_hadir']++;
        if (isset($totals[$row['profesi']])) {
            $totals[$row['profesi']]++;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>UTS_DenissiusA.D.P_Pendataan - Seminar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f4f6f8; }
        h1 { margin-bottom: 6px; }
        h2 { margin-top: 0; }
        form { background: #fff; border: 1px solid #ccc; padding: 16px; border-radius: 6px; }
        label { display: block; margin-top: 8px; font-weight: bold; }
        input[type="text"], select { width: 100%; padding: 6px 10px; margin-top: 4px; }
        fieldset { margin-top: 12px; border: 1px solid #ddd; padding: 10px; }
        legend { font-weight: bold; }
        .alert { padding: 10px 12px; border-radius: 4px; margin-bottom: 12px; }
        .alert.success { background: #e3f6e8; border: 1px solid #2e8b57; }
        .alert.error { background: #fbeaea; border: 1px solid #c0392b; }
        .alert.info { background: #e8f1fb; border: 1px solid #2980b9; }
        .forms-wrapper { display: flex; flex-wrap: wrap; gap: 24px; margin-top: 24px; }
        .panel { flex: 1 1 360px; display: flex; flex-direction: column; gap: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 32px; background: #fff; }
        th, td { border: 1px solid #aaa; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #dce5f5; }
        .recap { margin-top: 24px; background: #fff; border: 1px solid #ccc; padding: 12px; border-radius: 6px; width: 320px; }
        .readonly { background: #f7f7f7; border-color: #bbb; color: #333; }
        .inline-search { display: flex; gap: 8px; align-items: stretch; margin-top: 8px; }
        .inline-search input { flex: 1; }
        .inline-search button { white-space: nowrap; padding: 6px 16px; }
        .save-row { margin-top: 16px; display: flex; justify-content: flex-end; }
    </style>
</head>
<body>
    <h1>PENDAFTARAN SEMINAR NASIONAL</h1>
    <h1>UNIVERSITAS PAMULANG</h1>
    <h1>Programmer by DENISSIUS ADITIA DWI PERAYOGO</h1>

    <?php foreach ($alerts as $alert): ?>
        <div class="alert <?= htmlspecialchars($alert['type']) ?>">
            <?= htmlspecialchars($alert['text']) ?>
        </div>
    <?php endforeach; ?>

    <div class="forms-wrapper">
        <div class="panel">
            <h2>PENDAFTARAN SEMINAR</h2>
            <form method="post">
                <input type="hidden" name="action" value="register">
                <label>Nama Peserta</label>
                <input type="text" name="nama" placeholder="Nama lengkap">
                <label>Profesi</label>
                <select name="profesi">
                    <option value="">-- pilih --</option>
                    <option value="peneliti">Peneliti</option>
                    <option value="dosen">Dosen</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="umum">Umum</option>
                </select>
                <label>Instansi</label>
                <input type="text" name="instansi" placeholder="Nama instansi / kampus / perusahaan">
                <fieldset>
                    <legend>Topik</legend>
                    <?php foreach ($topics as $code => $title): ?>
                        <label style="font-weight: normal;">
                            <input type="checkbox" name="topics[]" value="<?= htmlspecialchars($code) ?>">
                            <?= htmlspecialchars($title) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
                <fieldset>
                    <legend>Pembayaran</legend>
                    <label style="font-weight: normal;">
                        <input type="radio" name="status_bayar" value="lunas"> Bayar (Lunas)
                    </label>
                    <label style="font-weight: normal;">
                        <input type="radio" name="status_bayar" value="belum" checked> Belum Bayar
                    </label>
                </fieldset>
                <button type="submit">SIMPAN</button>
            </form>
        </div>

        <div class="panel">
            <h2>DATA KEHADIRAN SEMINAR</h2>
            <form method="post">
                <input type="hidden" name="action" value="attendance">
                <label>No. Registrasi</label>
                <div class="inline-search">
                    <input type="text" name="reg_no" value="<?= htmlspecialchars($attendanceView['reg_no'] ?? $lastRegAttempt) ?>" placeholder="Masukan no. registrasi">
                    <button type="submit" name="mode" value="lookup">Cari</button>
                </div>

                <label>Nama Peserta</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($attendanceView['nama'] ?? '') ?>" readonly placeholder="Nama muncul setelah cari data">
                <label>Instansi</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($attendanceView['instansi'] ?? '') ?>" readonly placeholder="Instansi muncul setelah cari data">
                <label>Status Pembayaran</label>
                <input type="text" class="readonly" value="<?= htmlspecialchars($attendanceView['status_pembayaran'] ?? '') ?>" readonly placeholder="Status pembayaran terbaca otomatis">

                <fieldset>
                    <legend>Registrasi Ulang / Hadir</legend>
                    <label style="font-weight: normal;">
                        <input type="checkbox" name="hadir" value="1" <?= ($attendanceView['hadir'] ?? false) ? 'checked' : '' ?> <?= $attendanceView === null ? 'disabled' : '' ?>>
                        Peserta Hadir
                    </label>
                </fieldset>

                <fieldset>
                    <legend>Sertifikat</legend>
                    <label style="font-weight: normal;">
                        <input type="radio" name="sertifikat" value="Diambil"
                            <?= ($attendanceView !== null && ($attendanceView['selected_certificate'] ?? '') === 'Diambil') ? 'checked' : '' ?>
                            <?= $attendanceView === null ? 'disabled' : '' ?>>
                        Diambil
                    </label>
                    <label style="font-weight: normal;">
                        <input type="radio" name="sertifikat" value="Dikirim"
                            <?= ($attendanceView !== null && ($attendanceView['selected_certificate'] ?? '') === 'Dikirim') ? 'checked' : '' ?>
                            <?= $attendanceView === null ? 'disabled' : '' ?>>
                        Dikirim
                    </label>
                    <?php if ($attendanceView !== null && !($attendanceView['hadir'] ?? false)): ?>
                        <p style="margin-top:8px;color:#c0392b;">Centang “Peserta Hadir” agar sertifikat diterbitkan.</p>
                    <?php endif; ?>
                </fieldset>

                <div class="save-row">
                    <button type="submit" name="mode" value="save" <?= $attendanceView === null ? 'disabled' : '' ?>>SIMPAN</button>
                </div>
            </form>
        </div>
    </div>

    <h2 style="margin-top:40px;">Data Peserta Seminar</h2>
    <table>
        <thead>
        <tr>
            <th>No. Registrasi</th>
            <th>Nama Peserta</th>
            <th>Profesi</th>
            <th>Instansi</th>
            <th>Topik yang Dipilih</th>
            <th>Besar Pembayaran</th>
            <th>Status Bayar</th>
            <th>Registrasi Ulang (Hadir)</th>
            <th>Sertifikat</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($_SESSION['participants'])): ?>
            <tr><td colspan="9" style="text-align: center;">Belum ada data peserta.</td></tr>
        <?php else: ?>
            <?php foreach ($_SESSION['participants'] as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['reg_no']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= ucfirst(htmlspecialchars($row['profesi'])) ?></td>
                    <td><?= htmlspecialchars($row['instansi']) ?></td>
                    <td><?= htmlspecialchars(joinTopics($row['topics'], $topics)) ?></td>
                    <td><?= formatCurrency($row['total']) ?></td>
                    <td><?= htmlspecialchars($row['status_pembayaran']) ?></td>
                    <td><?= $row['hadir'] ? 'Hadir' : 'Tidak Hadir' ?></td>
                    <td><?= htmlspecialchars($row['sertifikat']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="recap">
        <strong>Rekap Peserta Hadir</strong>
        <p>Jumlah Peserta Hadir: <?= $totals['peserta_hadir'] ?></p>
        <p>Jml. Peneliti: <?= $totals['peneliti'] ?></p>
        <p>Jml. Dosen: <?= $totals['dosen'] ?></p>
        <p>Jml. Mahasiswa: <?= $totals['mahasiswa'] ?></p>
        <p>Jml. Peserta Umum: <?= $totals['umum'] ?></p>
    </div>
</body>
</html>