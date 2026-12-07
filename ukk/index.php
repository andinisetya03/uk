<?php
session_start();

// Daftar mata pelajaran (dipakai di form, hitungan, dan detail)
$mapel = ['mtk' => 'Matematika', 'indo' => 'Bahasa Indonesia', 'ipa' => 'IPA'];

// Reset data, atau bersihkan otomatis jika format data lama tidak cocok
if (isset($_GET['reset']) || !isset($_SESSION['siswa']) || (!empty($_SESSION['siswa']) && !isset($_SESSION['siswa'][0]['nilai']))) {
    $_SESSION['siswa'] = [];
    if (isset($_GET['reset'])) { header("Location: index.php"); exit; }
}

// Simpan data dari form
if (isset($_POST['simpan'])) {
    $n = [];
    foreach ($mapel as $k => $m) $n[$k] = max(0, min(100, (int) $_POST[$k]));

    $total = array_sum($n);
    $rata  = $total / 3;

    $_SESSION['siswa'][] = [
        'nama'    => trim($_POST['nama']),
        'nilai'   => $n,
        'total'   => $total,
        'rata'    => $rata,
        'tinggi'  => max($n),
        'rendah'  => min($n),
        'mtinggi' => $mapel[array_search(max($n), $n)],
        'mrendah' => $mapel[array_search(min($n), $n)],
        'status'  => $rata >= 70 ? 'LULUS' : 'TIDAK LULUS',
    ];
    header("Location: index.php");
    exit;
}

// Data untuk tampilan
$data   = $_SESSION['siswa'];
$jumlah = count($data);
$lulus  = count(array_filter($data, fn($d) => $d['status'] == 'LULUS'));
$rataKelas = $jumlah ? array_sum(array_column($data, 'rata')) / $jumlah : 0;
$detail = isset($_GET['detail'], $data[(int) $_GET['detail']]) ? $data[(int) $_GET['detail']] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nilai Siswa</title>
<!-- Favicon (ikon di tab browser) -->
<link rel="icon" href="logo.png">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="hero">
    <div class="hero-inner">
        <img src="logo.png" alt="Logo SMK Negeri Tengaran" class="logo">
        <div>
            <h1>Pengolahan Nilai Siswa</h1>
            <p>SMK Negeri Tengaran</p>
        </div>
    </div>
</div>

<div class="wrap">

    <!-- Statistik kelas -->
    <div class="stats">
        <div class="stat"><b><?= $jumlah ?></b><span>Total Siswa</span></div>
        <div class="stat"><b><?= $lulus ?></b><span>Lulus</span></div>
        <div class="stat"><b><?= $jumlah - $lulus ?></b><span>Tidak Lulus</span></div>
        <div class="stat"><b><?= number_format($rataKelas, 1) ?></b><span>Rata-rata Kelas</span></div>
    </div>

    <!-- Form input -->
    <div class="card">
        <h2>Input Nilai</h2>
        <form method="POST">
            <div class="full">
                <label>Nama Siswa</label>
                <input type="text" name="nama" required>
            </div>
            <?php foreach ($mapel as $k => $m) : ?>
            <div>
                <label><?= $m ?></label>
                <input type="number" name="<?= $k ?>" min="0" max="100" required>
            </div>
            <?php endforeach; ?>
            <button name="simpan">Simpan Data</button>
        </form>
    </div>

    <!-- Detail siswa -->
    <?php if ($detail) : ?>
    <div class="card">
        <h2>Detail: <?= htmlspecialchars($detail['nama']) ?></h2>

        <?php foreach ($mapel as $k => $m) : ?>
            <div class="row"><span><?= $m ?></span><b><?= $detail['nilai'][$k] ?></b></div>
            <div class="bar"><div style="width:<?= $detail['nilai'][$k] ?>%"></div></div>
        <?php endforeach; ?>

        <div class="info">
            <div><small>Total Nilai</small><b><?= $detail['total'] ?></b></div>
            <div><small>Rata-rata</small><b><?= number_format($detail['rata'], 2) ?></b></div>
            <div><small>Tertinggi</small><b><?= $detail['tinggi'] ?></b> (<?= $detail['mtinggi'] ?>)</div>
            <div><small>Terendah</small><b><?= $detail['rendah'] ?></b> (<?= $detail['mrendah'] ?>)</div>
            <div><small>Status</small>
                <span class="badge <?= $detail['status'] == 'LULUS' ? 'lulus' : 'tidak' ?>"><?= $detail['status'] ?></span>
            </div>
        </div>
        <p><a href="index.php">← Tutup detail</a></p>
    </div>
    <?php endif; ?>

    <!-- Tabel nilai -->
    <div class="card">
        <h2>Daftar Nilai Siswa</h2>
        <div class="scroll">
            <table>
                <tr>
                    <th>No</th><th>Nama</th><th>Total</th><th>Rata-rata</th>
                    <th>Tertinggi</th><th>Terendah</th><th>Status</th><th>Detail</th>
                </tr>
                <?php foreach ($data as $i => $d) : ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($d['nama']) ?></td>
                    <td><?= $d['total'] ?></td>
                    <td><?= number_format($d['rata'], 2) ?></td>
                    <td><?= $d['tinggi'] ?></td>
                    <td><?= $d['rendah'] ?></td>
                    <td><span class="badge <?= $d['status'] == 'LULUS' ? 'lulus' : 'tidak' ?>"><?= $d['status'] ?></span></td>
                    <td><a href="?detail=<?= $i ?>">Lihat</a></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$jumlah) : ?>
                <tr><td colspan="8">Belum ada data siswa.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <p class="reset"><a href="?reset" onclick="return confirm('Hapus semua data?')">Hapus semua data</a></p>
</div>

</body>
</html>