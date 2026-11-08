<?php
declare(strict_types=1);

/*
 | Bagian 22 — Detail satu siswa bermasalah: identitas, ringkasan poin per
 | aspek, seluruh riwayat pelanggaran (termasuk yang dibatalkan), riwayat
 | level penanganan, dan catatan tindak lanjut BK lama.
 | Akses: bk / admin. Tanpa identitas pencatat, WA, bukti, atau keterangan bebas.
 */

require_once __DIR__ . '/../../app/bootstrap.php';

auth_wajib(['bk', 'admin']);
$semester = semester_aktif();
$semesterId = (int) ($semester['id'] ?? 0);
$siswaId = (int) bilangan($_GET['siswa_id'] ?? 0);

$siswa = $siswaId > 0
    ? db_satu(
        "SELECT s.id, s.pengguna_id, s.nis, s.nama,
                COALESCE(k.nama, '-') AS kelas
         FROM siswa s LEFT JOIN kelas k ON k.id = s.kelas_id
         WHERE s.id = ? AND s.aktif = 1 LIMIT 1",
        [$siswaId]
    )
    : null;
if ($siswa === null) {
    http_response_code(404);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">'
        . '<title>Data siswa tidak ditemukan - SiDiPa</title>'
        . '<link rel="stylesheet" href="' . e(asset('css/sidipa.css')) . '"></head>'
        . '<body class="halaman-sederhana"><main class="kotak-sederhana">'
        . '<h1>Data siswa tidak ditemukan</h1>'
        . '<p>Siswa tidak ada atau sudah dinonaktifkan.</p>'
        . '<a class="tombol" href="' . e(url('pages/bk/penanganan.php')) . '">Kembali ke daftar</a>'
        . '</main></body></html>';
    exit;
}

$foto = foto_pengguna((int) $siswa['pengguna_id']);
$ringkasanSemua = $semesterId > 0 ? ringkasan_pelanggaran_semester($semesterId) : [];
$ringkasan = $ringkasanSemua[$siswaId] ?? [
    'total_negatif' => 0, 'jumlah_pelanggaran' => 0, 'jumlah_berat' => 0,
    'jumlah_sedang' => 0, 'level_otomatis' => 0,
];
$terkini = penanganan_terkini_semester($semesterId);
$t = $terkini[$siswaId] ?? null;
$levelOtomatis = (int) $ringkasan['level_otomatis'];
$levelEfektif = $t !== null ? (int) $t['level'] : $levelOtomatis;
$info = informasi_level($levelEfektif > 0 ? $levelEfektif : 1);
$statusEfektif = $t !== null ? (string) $t['status'] : ($levelOtomatis > 0 ? 'baru' : '');

$skor = $semesterId > 0 ? skor_per_aspek($siswaId, $semesterId) : [];
$agregat = ringkasan_skor_siswa($skor);
$radarCx = 350.0;
$radarCy = 220.0;
$radarR = 132.0;
$radarN = count($skor);
$radarKoordinat = static function (float $radius, int $index) use ($radarCx, $radarCy, $radarN): array {
    $sudut = deg2rad(-90 + ($radarN > 0 ? 360 * $index / $radarN : 0));
    return [$radarCx + cos($sudut) * $radius, $radarCy + sin($sudut) * $radius];
};
$radarNilai = [];
foreach ($skor as $i => $barisSkor) {
    // Grafik memakai capaian 0–100%; angka asli (termasuk minus/>100%) tetap ada di tabel.
    $persenGrafik = max(0.0, min(100.0, (float) $barisSkor['persentase']));
    [$x, $y] = $radarKoordinat($radarR * $persenGrafik / 100, (int) $i);
    [$lx, $ly] = $radarKoordinat($radarR + 43, (int) $i);
    $radarNilai[] = [
        'x' => $x, 'y' => $y, 'label_x' => $lx, 'label_y' => $ly,
        'anchor' => cos(deg2rad(-90 + ($radarN > 0 ? 360 * $i / $radarN : 0))) > 0.25
            ? 'start' : (cos(deg2rad(-90 + ($radarN > 0 ? 360 * $i / $radarN : 0))) < -0.25 ? 'end' : 'middle'),
        'aspek' => (string) $barisSkor['aspek'],
        'persentase' => (float) $barisSkor['persentase'],
    ];
}
$radarPoligon = implode(' ', array_map(
    static fn(array $p): string => round($p['x'], 1) . ',' . round($p['y'], 1),
    $radarNilai
));
$pelanggaran = catatan_pelanggaran_siswa($siswaId, $semesterId);
$penanganan = riwayat_penanganan_siswa($siswaId, $semesterId);
$timelinePenanganan = array_slice(array_reverse($penanganan), -6);
$tindakLanjut = $semesterId > 0
    ? db_semua(
        'SELECT id, pemicu, tindak_lanjut, status, tanggal FROM pembinaan
         WHERE siswa_id = ? AND semester_id = ? ORDER BY tanggal DESC, id DESC LIMIT 100',
        [$siswaId, $semesterId]
    )
    : [];

halaman_atas('Detail Penanganan', $siswa['nama'] . ' · ' . $siswa['kelas'], [
    'nav' => 'siswa',
    'aksi' => '<a class="tombol tombol-putih" href="' . e(url('pages/bk/penanganan.php')) . '">' . ikon('panah_kiri', 20) . ' Kembali</a>',
]);
?>

<section class="kartu kartu-sapa-siswa bg-ungu margin-bawah">
  <?php if ($foto !== ''): ?>
    <img class="foto-profil" src="<?= e(url($foto)) ?>" alt="Foto profil <?= e($siswa['nama']) ?>">
  <?php else: ?>
    <span class="foto-profil foto-inisial" aria-hidden="true"><?= e(inisial((string) $siswa['nama'])) ?></span>
  <?php endif; ?>
  <div class="sapa-siswa">
    <p class="label-kecil">Profil siswa · <?= e($semester['nama'] ?? 'Semester tidak tersedia') ?></p>
    <h2 style="margin:0"><?= e($siswa['nama']) ?></h2>
    <p class="teks-kecil" style="margin:4px 0 0">NIS <?= e($siswa['nis']) ?> · <?= e($siswa['kelas']) ?> · Tahun ajaran <?= e($semester['tahun_ajaran'] ?? '-') ?></p>
    <p class="teks-kecil" style="margin:6px 0 0">Semester ini tercatat <?= e((string) $ringkasan['jumlah_pelanggaran']) ?> pelanggaran aktif dengan total pengurangan <?= e((string) $ringkasan['total_negatif']) ?> poin. Level saat ini <?= e($levelEfektif > 0 ? informasi_level($levelEfektif)['kode'] : 'belum ditetapkan') ?>.</p>
  </div>
</section>

<div class="grid grid-stat margin-bawah">
  <div class="kartu kartu-stat bg-koral"><p class="label-kecil">Total poin negatif</p><span class="angka mono"><?= e((string) $ringkasan['total_negatif']) ?></span></div>
  <div class="kartu kartu-stat bg-oranye"><p class="label-kecil">Pelanggaran berat</p><span class="angka mono"><?= e((string) $ringkasan['jumlah_berat']) ?></span></div>
  <div class="kartu kartu-stat bg-biru"><p class="label-kecil">Level otomatis</p><span class="angka mono"><?= e($levelOtomatis > 0 ? informasi_level($levelOtomatis)['kode'] : '-') ?></span></div>
  <div class="kartu kartu-stat bg-ungu"><p class="label-kecil">Level penanganan</p><span class="angka mono"><?= e($levelEfektif > 0 ? $info['kode'] : '-') ?></span></div>
</div>

<section class="kartu timeline-kartu margin-bawah">
  <div class="timeline-judul">
    <div>
      <p class="label-kecil">Proses penanganan</p>
      <h2 style="margin:0">Riwayat tahap &amp; tanggal</h2>
    </div>
    <span class="chip badge-abu"><?= e((string) count($penanganan)) ?> catatan</span>
  </div>
  <?php if ($timelinePenanganan !== []): ?>
    <p class="teks-kecil">Tahap yang benar-benar dicatat BK, diurutkan dari yang lebih lama ke terbaru. Geser mendatar untuk melihat semua tahap.</p>
    <div class="timeline-scroll" role="region" aria-label="Garis waktu proses penanganan siswa" tabindex="0">
      <ol class="timeline-penanganan">
        <?php foreach ($timelinePenanganan as $index => $p): ?>
          <?php $infoRiwayat = informasi_level((int) $p['level']); ?>
          <li class="timeline-item">
            <p class="timeline-tanggal"><?= e(tanggal_indonesia($p['tanggal'], false)) ?></p>
            <div class="timeline-rel">
              <span class="timeline-titik <?= e(badge_status_penanganan((string) $p['status'])) ?>" aria-label="<?= e(label_status_penanganan((string) $p['status'])) ?>">
                <?= e($infoRiwayat['kode']) ?>
              </span>
            </div>
            <h3><?= e($infoRiwayat['nama']) ?></h3>
            <p class="timeline-tahap"><?= e((string) ($p['tahap'] !== '' ? $p['tahap'] : $infoRiwayat['tahap'])) ?></p>
            <p class="timeline-pj"><strong>Penanggung jawab:</strong> <?= e((string) ($p['penanggung_jawab'] !== '' ? $p['penanggung_jawab'] : $infoRiwayat['penanggung_jawab'])) ?></p>
            <span class="chip <?= e(badge_status_penanganan((string) $p['status'])) ?>"><?= e(label_status_penanganan((string) $p['status'])) ?></span>
            <?php if (trim((string) ($p['catatan'] ?? '')) !== ''): ?>
              <p class="timeline-catatan"><?= e((string) $p['catatan']) ?></p>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
    <?php if (count($penanganan) > count($timelinePenanganan)): ?>
      <p class="teks-kecil">Menampilkan <?= e((string) count($timelinePenanganan)) ?> tahap terbaru; riwayat lengkap tersedia pada tabel di bawah.</p>
    <?php endif; ?>
  <?php else: ?>
    <div class="pesan pesan-info" role="status" style="margin-top:12px"><?= ikon('info', 20) ?><span>Belum ada proses penanganan yang dicatat. Tetapkan level untuk memulai riwayat.</span></div>
  <?php endif; ?>
</section>

<section class="kartu margin-bawah">
  <p class="label-kecil">Penanganan berjalan</p>
  <div class="baris-tombol" style="align-items:center;gap:12px">
    <?php if ($levelEfektif > 0): ?>
      <span class="chip <?= e(badge_level($levelEfektif)) ?>"><?= e($info['kode']) ?> — <?= e($info['nama']) ?></span>
    <?php else: ?>
      <span class="chip badge-abu">Belum ditetapkan</span>
    <?php endif; ?>
    <?php if ($statusEfektif !== ''): ?>
      <span class="chip <?= e(badge_status_penanganan($statusEfektif)) ?>"><?= e(label_status_penanganan($statusEfektif)) ?></span>
    <?php endif; ?>
  </div>
  <p style="margin:10px 0 4px"><strong>Tahap:</strong> <?= e($t !== null && $t['tahap'] !== '' ? $t['tahap'] : ($levelEfektif > 0 ? $info['tahap'] : 'Belum ada tahap penanganan.')) ?></p>
  <p style="margin:0 0 4px"><strong>Penanggung jawab:</strong> <?= e($t !== null && $t['penanggung_jawab'] !== '' ? $t['penanggung_jawab'] : ($levelEfektif > 0 ? $info['penanggung_jawab'] : '-')) ?></p>
  <p style="margin:0"><strong>Catatan terakhir:</strong> <?= e($t !== null && ($t['catatan'] ?? '') !== '' ? $t['catatan'] : 'Belum ada catatan.') ?></p>
  <p class="teks-kecil" style="margin:8px 0 0">Alasan level otomatis: <?= e(alasan_level_otomatis($ringkasan)) ?>. Catatan dibatalkan tidak menaikkan level.</p>
  <?php if ($levelEfektif !== $levelOtomatis && $t !== null): ?>
    <p class="teks-kecil" style="margin:4px 0 0">Level ditetapkan BK (<?= e($info['kode']) ?>), berbeda dari rekomendasi otomatis <?= e($levelOtomatis > 0 ? informasi_level($levelOtomatis)['kode'] : '-') ?>.</p>
  <?php endif; ?>
  <div class="baris-tombol margin-atas">
    <a class="tombol tombol-utama" href="<?= e(url('pages/bk/penanganan.php')) ?>"><?= ikon('simpan', 18) ?> Tetapkan / ubah level</a>
    <a class="tombol tombol-putih" href="<?= e(url('pages/bk/tindak_lanjut.php')) ?>"><?= ikon('catatan', 18) ?> Tindak lanjut BK</a>
  </div>
</section>

<?= bagian_judul('Profil statistik siswa', 'Radar enam aspek · rata-rata capaian ' . $agregat['rata_persen'] . '% (' . $agregat['predikat'] . ').') ?>
<?php if ($radarN >= 3): ?>
  <figure class="kartu radar-kartu margin-bawah" aria-labelledby="judul-radar-siswa">
    <figcaption id="judul-radar-siswa" class="label-kecil">Capaian terhadap target semester</figcaption>
    <div class="radar-bungkus">
      <svg class="radar-svg" viewBox="0 0 700 460" role="img" aria-labelledby="judul-radar-svg deskripsi-radar-svg">
        <title id="judul-radar-svg">Grafik radar enam aspek karakter <?= e($siswa['nama']) ?></title>
        <desc id="deskripsi-radar-svg">Perbandingan persentase capaian <?= e(implode(', ', array_column($skor, 'aspek'))) ?> terhadap target semester.</desc>
        <?php foreach ([25, 50, 75, 100] as $lingkar): ?>
          <?php
            $titikCincin = [];
            foreach ($skor as $i => $_):
                [$gx, $gy] = $radarKoordinat($radarR * $lingkar / 100, (int) $i);
                $titikCincin[] = round($gx, 1) . ',' . round($gy, 1);
            endforeach;
          ?>
          <polygon points="<?= e(implode(' ', $titikCincin)) ?>" fill="<?= $lingkar === 100 ? '#39b7df' : 'none' ?>" fill-opacity="<?= $lingkar === 100 ? '.10' : '0' ?>" stroke="#67a9bf" stroke-width="1.2" />
        <?php endforeach; ?>
        <?php foreach ($skor as $i => $_): ?>
          <?php [$ax, $ay] = $radarKoordinat($radarR, (int) $i); ?>
          <line x1="<?= e((string) $radarCx) ?>" y1="<?= e((string) $radarCy) ?>" x2="<?= e((string) round($ax, 1)) ?>" y2="<?= e((string) round($ay, 1)) ?>" stroke="#77aabc" stroke-width="1.2" />
        <?php endforeach; ?>
        <polygon points="<?= e($radarPoligon) ?>" fill="#37b8e0" fill-opacity=".62" stroke="#157caa" stroke-width="3" stroke-linejoin="round" />
        <?php foreach ($radarNilai as $titik): ?>
          <circle cx="<?= e((string) round($titik['x'], 1)) ?>" cy="<?= e((string) round($titik['y'], 1)) ?>" r="5" fill="#fff" stroke="#126d98" stroke-width="3" />
          <text x="<?= e((string) round($titik['label_x'], 1)) ?>" y="<?= e((string) round($titik['label_y'] - 5, 1)) ?>" text-anchor="<?= e($titik['anchor']) ?>" font-size="13" font-weight="700" fill="#173b4a">
            <?= e($titik['aspek']) ?>
            <tspan x="<?= e((string) round($titik['label_x'], 1)) ?>" dy="16" font-size="12" font-weight="500"><?= e(number_format($titik['persentase'], 1, ',', '.')) ?>%</tspan>
          </text>
        <?php endforeach; ?>
      </svg>
    </div>
    <figcaption class="teks-kecil">Grafik dibatasi 0–100% agar mudah dibandingkan. Nilai di bawah 0% tampil pada batas 0%, nilai di atas 100% pada batas 100%; skor dan persentase aslinya tetap ditampilkan pada tabel.</figcaption>
  </figure>
<?php else: ?>
  <div class="pesan pesan-info margin-bawah" role="status"><?= ikon('info', 20) ?><span>Grafik radar memerlukan sedikitnya tiga aspek yang aktif.</span></div>
<?php endif; ?>

<?= bagian_judul('Rincian skor per aspek', 'Nilai asli, target, persentase, dan predikat semester berjalan.') ?>
<div class="tabel-bungkus margin-bawah">
  <table class="tabel">
    <thead><tr><th>Aspek</th><th>Skor</th><th>Persentase</th><th>Predikat</th><th>Keterangan</th></tr></thead>
    <tbody>
    <?php foreach ($skor as $a): ?>
      <tr><td><?= e($a['aspek']) ?></td><td class="mono"><?= e((string) $a['skor']) ?> / <?= e((string) $a['target']) ?></td>
        <td class="mono"><?= e((string) $a['persentase']) ?>%</td><td><strong><?= e($a['predikat']) ?></strong></td><td><?= e($a['keterangan']) ?></td></tr>
    <?php endforeach; ?>
    <?php if ($skor === []): ?><tr><td colspan="5" class="tabel-kosong">Belum ada data aspek.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= bagian_judul('Riwayat pelanggaran', count($pelanggaran) . ' catatan · termasuk yang dibatalkan · tanpa identitas pencatat') ?>
<div class="tabel-bungkus margin-bawah">
  <table class="tabel">
    <thead><tr><th>Tanggal</th><th>Jam</th><th>Kejadian</th><th>Aspek</th><th>Poin</th><th>Tingkat</th><th>Sumber</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($pelanggaran as $c): ?>
      <?php $waktu = strtotime((string) $c['dibuat_pada']); ?>
      <tr>
        <td class="mono"><?= e(tanggal_indonesia($c['tanggal'], false)) ?></td>
        <td class="mono"><?= e($waktu !== false ? date('H:i', $waktu) : '-') ?></td>
        <td><?= e($c['kejadian']) ?></td>
        <td><?= e($c['aspek']) ?></td>
        <td class="mono"><?= e((string) $c['poin']) ?></td>
        <td><?= e($c['tingkat'] === 'none' ? '-' : $c['tingkat']) ?></td>
        <td><?= e($c['sumber']) ?></td>
        <td><span class="chip <?= $c['status'] === 'aktif' ? 'badge-koral' : 'badge-abu' ?>"><?= e($c['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
    <?php if ($pelanggaran === []): ?><tr><td colspan="8" class="tabel-kosong">Belum ada catatan pelanggaran pada semester ini.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= bagian_judul('Riwayat level penanganan', 'Jejak setiap penetapan, kenaikan, dan penurunan level') ?>
<div class="tabel-bungkus margin-bawah">
  <table class="tabel">
    <thead><tr><th>Tanggal</th><th>Level</th><th>Status</th><th>Tahap penanganan</th><th>Penanggung jawab</th><th>Catatan</th></tr></thead>
    <tbody>
    <?php foreach ($penanganan as $p): ?>
      <?php $lv = (int) $p['level']; $i = informasi_level($lv); ?>
      <tr>
        <td class="mono"><?= e(tanggal_indonesia($p['tanggal'], false)) ?></td>
        <td><span class="chip <?= e(badge_level($lv)) ?>"><?= e($i['kode']) ?></span><br><span class="teks-kecil"><?= e($i['nama']) ?></span></td>
        <td><span class="chip <?= e(badge_status_penanganan((string) $p['status'])) ?>"><?= e(label_status_penanganan((string) $p['status'])) ?></span></td>
        <td><?= e((string) $p['tahap']) ?></td>
        <td><?= e((string) $p['penanggung_jawab']) ?></td>
        <td><?= e((string) ($p['catatan'] ?? '-')) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if ($penanganan === []): ?><tr><td colspan="6" class="tabel-kosong">Belum ada penetapan level. Buka halaman Siswa Bermasalah untuk menetapkannya.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= bagian_judul('Catatan tindak lanjut BK', 'Dari menu Tindak Lanjut / Siswa Pembinaan') ?>
<div class="tabel-bungkus">
  <table class="tabel">
    <thead><tr><th>Tanggal</th><th>Pemicu</th><th>Status</th><th>Catatan</th></tr></thead>
    <tbody>
    <?php foreach ($tindakLanjut as $b): ?>
      <tr>
        <td class="mono"><?= e(tanggal_indonesia($b['tanggal'], false)) ?></td>
        <td><?= e($b['pemicu']) ?></td>
        <td><span class="chip <?= e(badge_status_penanganan((string) $b['status'])) ?>"><?= e(label_status_penanganan((string) $b['status'])) ?></span></td>
        <td><?= e((string) ($b['tindak_lanjut'] ?? '-')) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if ($tindakLanjut === []): ?><tr><td colspan="4" class="tabel-kosong">Belum ada catatan tindak lanjut.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php halaman_bawah(); ?>
