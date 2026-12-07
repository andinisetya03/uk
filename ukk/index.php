<?php
session_start();

// Menyiapkan data siswa
if (!isset($_SESSION['siswa'])) $_SESSION['siswa'] = [];

// Daftar mata pelajaran
$mapel = ['mtk' => 'Matematika', 'indo' => 'Bahasa', 'ipa' => 'IPA'];

// Menyimpan data dari form
if (isset($_POST['simpan'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $nilai = [];

    // Mengambil nilai setiap mata pelajaran
    foreach ($mapel as $key => $namaMapel) {
        $nilai[$key] = (int) $_POST[$key];
    }

    // Menghitung total dan rata-rata
    $total = array_sum($nilai);
    $rata = $total / 3;

    // Menentukan kelulusan
    $status = $rata >= 70 ? 'LULUS' : 'TIDAK LULUS';

    // Menyimpan data siswa
    $_SESSION['siswa'][] = [
        'nama' => $nama,
        'nilai' => $nilai,
        'total' => $total,
        'rata' => $rata,
        'tinggi' => max($nilai),
        'rendah' => min($nilai),
        'status' => $status
    ];

    header("Location: index.php");
    exit;
}

// Mengambil seluruh data siswa
$data = $_SESSION['siswa'];
$jumlah = count($data);

// Mengambil data untuk pop-up detail
$id = isset($_GET['detail']) ? (int) $_GET['detail'] : -1;
$detail = $data[$id] ?? null;

// Menghitung jumlah kelulusan dan nilai tertinggi/terendah
$lulus = 0;
$semuaNilai = [];

foreach ($data as $s) {
    if ($s['status'] == 'LULUS') $lulus++;
    $semuaNilai = array_merge($semuaNilai, $s['nilai']);
}

$tertinggi = $semuaNilai ? max($semuaNilai) : 0;
$terendah = $semuaNilai ? min($semuaNilai) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengolahan Nilai Ujian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Header aplikasi -->
<header>
    <img src="logo.png" alt="Logo Sekolah">
    <div>
        <h2>Aplikasi Pengolahan Nilai Ujian</h2>
        <p>SMK Negeri Tengaran</p>
    </div>
</header>

<main>

<!-- Form input nilai -->
<section class="card">
    <h3>Input Nilai Siswa</h3>

    <form method="POST">
        <label>Nama Siswa</label>
        <input type="text" name="nama" placeholder="Masukkan nama siswa" required>

        <div class="form-grid">
            <?php foreach ($mapel as $key => $namaMapel): ?>
                <div>
                    <label><?= $namaMapel ?></label>
                    <input type="number" name="<?= $key ?>" min="0" max="100" placeholder="0-100" required>
                </div>
            <?php endforeach; ?>
        </div>

        <button name="simpan">Simpan Nilai</button>
    </form>
</section>

<!-- Tabel daftar nilai -->
<section class="card">
    <h3>Daftar Nilai Siswa</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <?php foreach ($mapel as $namaMapel): ?>
                <th><?= $namaMapel ?></th>
            <?php endforeach; ?>
            <th>Rata-rata</th>
            <th>Keterangan</th>
            <th>Detail</th>
        </tr>

        <?php foreach ($data as $i => $s): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $s['nama'] ?></td>

            <?php foreach ($mapel as $key => $namaMapel): ?>
                <td><?= $s['nilai'][$key] ?></td>
            <?php endforeach; ?>

            <td><?= number_format($s['rata'], 2) ?></td>
            <td><span class="badge"><?= $s['status'] ?></span></td>
            <td><a href="?detail=<?= $i ?>" class="detail-btn">Lihat</a></td>
        </tr>
        <?php endforeach; ?>

        <?php if (!$data): ?>
            <tr><td colspan="8">Belum ada data siswa.</td></tr>
        <?php endif; ?>
    </table>
</section>

<!-- Informasi hasil pengolahan -->
<section class="info-grid">
    <div class="info"><p>Jumlah Siswa</p><h2><?= $jumlah ?></h2></div>
    <div class="info"><p>Siswa Lulus</p><h2><?= $lulus ?></h2></div>
    <div class="info"><p>Tidak Lulus</p><h2><?= $jumlah - $lulus ?></h2></div>
    <div class="info"><p>Nilai Tertinggi</p><h2><?= $tertinggi ?></h2></div>
    <div class="info"><p>Nilai Terendah</p><h2><?= $terendah ?></h2></div>
</section>

</main>

<!-- Pop-up detail siswa -->
<?php if ($detail): ?>
<div class="overlay">
    <div class="popup">
        <h3>INFORMASI SISWA</h3>
        <p class="sub">Detail Nilai Siswa</p>

        <h2><?= $detail['nama'] ?></h2>

        <?php foreach ($mapel as $key => $namaMapel): ?>
            <div class="nilai-row">
                <span><?= $namaMapel ?></span>
                <b><?= $detail['nilai'][$key] ?></b>
            </div>
        <?php endforeach; ?>

        <div class="total">
            <p>Total Nilai</p>
            <h2><?= $detail['total'] ?></h2>
            <p>Rata-rata: <?= number_format($detail['rata'], 2) ?></p>
        </div>

        <div class="form-grid">
            <div class="info">
                <p>Nilai Tertinggi</p>
                <h2><?= $detail['tinggi'] ?></h2>
            </div>
            <div class="info">
                <p>Nilai Terendah</p>
                <h2><?= $detail['rendah'] ?></h2>
            </div>
        </div>

        <span class="badge"><?= $detail['status'] ?></span>
        <a href="index.php" class="back-btn">Kembali</a>
    </div>
</div>
<?php endif; ?>

</body>
</html>