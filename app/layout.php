<?php
declare(strict_types=1);

function menu_samping_utama(string $peran): array
{
    if ($peran === 'admin') {
        return [
            ['label' => 'Dashboard', 'url' => 'pages/admin/dashboard.php', 'ikon' => 'beranda'],
            ['label' => 'Siswa', 'url' => 'pages/admin/siswa.php', 'ikon' => 'siswa'],
            ['label' => 'Kelas', 'url' => 'pages/admin/kelas.php', 'ikon' => 'kelas'],
            ['label' => 'Impor CSV', 'url' => 'pages/admin/impor_siswa.php', 'ikon' => 'unggah'],
            ['label' => 'Cetak Kartu QR', 'url' => 'pages/admin/kartu.php', 'ikon' => 'cetak'],
            ['label' => 'Pengguna', 'url' => 'pages/admin/pengguna.php', 'ikon' => 'pengguna'],
            ['label' => 'Katalog Poin', 'url' => 'pages/admin/katalog.php', 'ikon' => 'katalog'],
            ['label' => 'Pengaturan', 'url' => 'pages/admin/pengaturan.php', 'ikon' => 'pengaturan'],
            ['label' => 'Semester & Sertifikat', 'url' => 'pages/admin/sertifikat.php', 'ikon' => 'sertifikat'],
            ['label' => 'Hari Libur', 'url' => 'pages/admin/hari_libur.php', 'ikon' => 'libur'],
            ['label' => 'Rekap Kehadiran', 'url' => 'pages/umum/rekap_kehadiran.php', 'ikon' => 'rekap'],
            ['label' => 'Laporan', 'url' => 'pages/umum/laporan.php', 'ikon' => 'grafik'],
            ['label' => 'Proses Manual Cron', 'url' => 'pages/admin/proses_cron.php', 'ikon' => 'cron'],
            ['label' => 'Antrian WA', 'url' => 'pages/admin/antrian_wa.php', 'ikon' => 'wa'],
            ['label' => 'Banding Siswa', 'url' => 'pages/guru/banding.php', 'ikon' => 'banding'],
            ['label' => 'Siswa Pembinaan', 'url' => 'pages/guru/pembinaan.php', 'ikon' => 'pembinaan'],
            ['label' => 'Log Akses', 'url' => 'pages/admin/log_akses.php', 'ikon' => 'log'],
        ];
    }
    if ($peran === 'bk') {
        return [
            ['kelompok' => 'RINGKASAN', 'label' => 'Dashboard BK', 'url' => 'pages/bk/beranda.php', 'ikon' => 'beranda'],
            ['kelompok' => 'LAYANAN SISWA', 'label' => 'Siswa Bermasalah', 'url' => 'pages/bk/penanganan.php', 'ikon' => 'peringatan'],
            ['kelompok' => 'LAYANAN SISWA', 'label' => 'Siswa Pembinaan', 'url' => 'pages/guru/pembinaan.php', 'ikon' => 'pembinaan'],
            ['kelompok' => 'LAYANAN SISWA', 'label' => 'Tindak Lanjut', 'url' => 'pages/bk/tindak_lanjut.php', 'ikon' => 'catatan'],
            ['kelompok' => 'DATA & LAPORAN', 'label' => 'Laporan', 'url' => 'pages/umum/laporan.php', 'ikon' => 'grafik'],
            ['kelompok' => 'DATA & LAPORAN', 'label' => 'Rekap Kehadiran', 'url' => 'pages/umum/rekap_kehadiran.php', 'ikon' => 'rekap'],
        ];
    }
    if ($peran === 'kepsek') {
        return [
            ['label' => 'Dashboard', 'url' => 'pages/kepsek/beranda.php', 'ikon' => 'beranda'],
            ['label' => 'Laporan', 'url' => 'pages/umum/laporan.php', 'ikon' => 'grafik'],
            ['label' => 'Rekap Kehadiran', 'url' => 'pages/umum/rekap_kehadiran.php', 'ikon' => 'rekap'],
            ['label' => 'Rekap Skor', 'url' => 'pages/umum/rekap.php', 'ikon' => 'rekap'],
        ];
    }
    return [
        ['label' => 'Beranda', 'url' => 'pages/umum/beranda.php', 'ikon' => 'beranda'],
        ['label' => 'Siswa', 'url' => 'pages/umum/siswa.php', 'ikon' => 'siswa'],
        ['label' => 'Rekap', 'url' => 'pages/umum/rekap.php', 'ikon' => 'rekap'],
        ['label' => 'Notifikasi', 'url' => 'pages/umum/notifikasi.php', 'ikon' => 'lonceng'],
    ];
}

function menu_bawah_utama(): array
{
    return [
        ['id' => 'beranda', 'label' => 'Beranda', 'ikon' => 'beranda', 'url' => 'pages/umum/beranda.php'],
        ['id' => 'siswa', 'label' => 'Siswa', 'ikon' => 'siswa', 'url' => 'pages/umum/siswa.php'],
        ['id' => 'rekap', 'label' => 'Rekap', 'ikon' => 'rekap', 'url' => 'pages/umum/rekap.php'],
        ['id' => 'profil', 'label' => 'Profil', 'ikon' => 'profil', 'url' => 'pages/profil.php'],
    ];
}

/**
 * Menu bawah disesuaikan per peran. Untuk siswa, item "Siswa" (daftar data
 * siswa yang hanya berisi dirinya sendiri) diganti menjadi "Sertifikat".
 */
function menu_bawah_peran(string $peran): array
{
    if ($peran === 'bk') {
        return [
            ['id' => 'beranda', 'label' => 'Beranda', 'ikon' => 'beranda', 'url' => 'pages/bk/beranda.php'],
            ['id' => 'siswa', 'label' => 'Siswa', 'ikon' => 'peringatan', 'url' => 'pages/bk/penanganan.php'],
            ['id' => 'tindak', 'label' => 'Tindak Lanjut', 'ikon' => 'catatan', 'url' => 'pages/bk/tindak_lanjut.php'],
            ['id' => 'laporan', 'label' => 'Laporan', 'ikon' => 'grafik', 'url' => 'pages/umum/laporan.php'],
        ];
    }
    $menu = menu_bawah_utama();
    if ($peran === 'siswa') {
        foreach ($menu as $i => $item) {
            if ($item['id'] === 'siswa') {
                $menu[$i]['label'] = 'Sertifikat';
                $menu[$i]['ikon'] = 'sertifikat';
                $menu[$i]['url'] = 'pages/siswa/sertifikat.php';
            }
        }
    }
    return $menu;
}

function nav_aktif_dari_skrip(): string
{
    $skrip = strtolower(basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')));
    if (auth_peran() === 'bk') {
        if (str_contains($skrip, 'beranda') || str_contains($skrip, 'dashboard')) { return 'beranda'; }
        if (in_array($skrip, ['penanganan.php', 'penanganan_detail.php', 'pembinaan.php'], true)) { return 'siswa'; }
        if ($skrip === 'tindak_lanjut.php') { return 'tindak'; }
        if (in_array($skrip, ['laporan.php', 'rekap_kehadiran.php', 'rekap.php'], true)) { return 'laporan'; }
        return '';
    }
    foreach (['beranda', 'dashboard'] as $kunci) {
        if (str_contains($skrip, $kunci)) {
            return 'beranda';
        }
    }
    foreach (['siswa', 'impor', 'kelas'] as $kunci) {
        if (str_contains($skrip, $kunci)) {
            return 'siswa';
        }
    }
    foreach (['rekap', 'laporan'] as $kunci) {
        if (str_contains($skrip, $kunci)) {
            return 'rekap';
        }
    }
    foreach (['profil', 'ganti_password'] as $kunci) {
        if (str_contains($skrip, $kunci)) {
            return 'profil';
        }
    }
    // Halaman lain (katalog, pengaturan, cron, log) tidak menandai kotak kuning.
    return '';
}

function jumlah_notifikasi_belum_dibaca(int $penggunaId): int
{
    try {
        return (int) db_nilai(
            'SELECT COUNT(*) FROM notifikasi WHERE pengguna_id = ? AND dibaca = 0',
            [$penggunaId],
            0
        );
    } catch (Throwable $galat) {
        return 0;
    }
}

/** Tag kepala PWA: manifest, ikon, warna tema, dan basis URL untuk service worker. */
function pwa_meta(): string
{
    $basis = basis_url();
    $manifest = url('manifest.webmanifest');
    $ikon192 = asset('img/icon-192.png');
    $ikon512 = asset('img/icon-512.png');
    $apple = asset('img/apple-touch-icon.png');
    $favicon = asset('img/favicon.png');
    $svg = asset('img/logo-sidipa.svg');

    return '<meta name="theme-color" content="#F8FAFC">'
        . '<meta name="sidipa-base" content="' . e($basis) . '">'
        . '<meta name="description" content="SiDiPa — penilaian karakter siswa, kehadiran QR, ibadah, dan sertifikat digital.">'
        . '<meta name="apple-mobile-web-app-capable" content="yes">'
        . '<meta name="mobile-web-app-capable" content="yes">'
        . '<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">'
        . '<meta name="apple-mobile-web-app-title" content="SiDiPa">'
        . '<meta name="application-name" content="SiDiPa">'
        . '<meta name="msapplication-TileColor" content="#FACC15">'
        . '<meta name="format-detection" content="telephone=no">'
        . '<link rel="manifest" href="' . e($manifest) . '">'
        . '<link rel="icon" type="image/png" sizes="64x64" href="' . e($favicon) . '">'
        . '<link rel="icon" type="image/svg+xml" href="' . e($svg) . '">'
        . '<link rel="apple-touch-icon" href="' . e($apple) . '">'
        . '<link rel="apple-touch-icon" sizes="192x192" href="' . e($ikon192) . '">'
        . '<link rel="apple-touch-icon" sizes="512x512" href="' . e($ikon512) . '">';
}

/** Skrip PWA yang dimuat di akhir setiap halaman. */
function pwa_skrip(): string
{
    return '<script src="' . e(asset('js/pwa.js')) . '" defer></script>';
}

/** Kepala halaman umum: header, sidebar desktop, judul, pesan flash. */
function halaman_atas(string $judul, string $keterangan = '', array $opsi = []): void
{
    $pengguna = auth_pengguna();
    $peran = $pengguna['peran'] ?? 'tamu';
    $nama = $pengguna['nama'] ?? 'Pengguna';
    $skrip = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $sidebar = in_array($peran, ['admin', 'bk', 'kepsek'], true);
    $aktif = (string) ($opsi['nav'] ?? nav_aktif_dari_skrip());
    $namaSekolah = pengaturan('nama_sekolah', 'SMK SiDiPa');
    $belum = $pengguna ? jumlah_notifikasi_belum_dibaca((int) $pengguna['id']) : 0;

    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">';
    echo pwa_meta();
    echo csrf_meta();
    echo '<title>' . e($judul) . ' - SiDiPa</title>';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">';
    echo '<link rel="stylesheet" href="' . e(asset('css/sidipa.css')) . '">';
    echo '<link rel="stylesheet" href="' . e(asset('css/redesign.css')) . '">';
    echo '</head><body class="peran-' . e($peran) . '"><div class="kerangka">';

    if ($sidebar) {
        echo '<aside class="sidebar" aria-label="Menu utama"><a class="merek-samping" href="' . e(url(auth_landing($peran))) . '">';
        echo '<span class="kotak-logo">' . ikon('sekolah', 26) . '</span><span>SiDiPa<small>' . e($peran === 'admin' ? 'Panel admin' : ($peran === 'bk' ? 'Bimbingan konseling' : 'Kepala sekolah')) . '</small></span></a>';
        echo '<nav class="nav-samping" aria-label="Navigasi utama"><p class="label-kecil">MENU</p>';
        $halamanAktif = $skrip === 'penanganan_detail.php' ? 'penanganan.php' : $skrip;
        $grupMenu = [];
        foreach (menu_samping_utama($peran) as $itemMenu) {
            $grupMenu[(string) ($itemMenu['kelompok'] ?? '')][] = $itemMenu;
        }
        $indeksGrup = 0;
        foreach ($grupMenu as $namaGrup => $daftarItem) {
            $idDaftar = 'menu-samping-' . $indeksGrup++;
            echo '<div class="nav-menu-grup">';
            if ($namaGrup !== '') {
                echo '<button class="nav-menu-judul" type="button" data-toggle-menu-grup aria-expanded="true" aria-controls="' . e($idDaftar) . '">'
                    . '<span>' . e($namaGrup) . '</span>' . ikon('panah_kanan', 15, 'nav-menu-panah') . '</button>';
            }
            echo '<div class="nav-menu-anak' . ($namaGrup === '' ? ' nav-menu-anak-datar' : '') . '" id="' . e($idDaftar) . '">';
            foreach ($daftarItem as $item) {
                $isAktif = basename($item['url']) === $halamanAktif ? ' aria-current="page" class="item-samping aktif"' : ' class="item-samping"';
                echo '<a' . $isAktif . ' href="' . e(url($item['url'])) . '">' . ikon($item['ikon'], 22)
                    . '<span>' . e($item['label']) . '</span></a>';
            }
            echo '</div></div>';
        }
        echo '</nav><div class="kaki-samping"><a class="profil-samping" href="' . e(url('pages/profil.php')) . '">';
        $fotoSamping = foto_pengguna((int) ($pengguna['id'] ?? 0));
        echo ($fotoSamping !== '' ? '<img src="' . e(url($fotoSamping)) . '" alt="" width="38" height="38">' : '<span class="avatar-inisial">' . e(inisial($nama)) . '</span>');
        echo '<span class="profil-samping-info"><strong>' . e($nama) . '</strong><small>' . e(label_peran($peran)) . '</small></span></a>';
        echo '<a class="item-samping keluar-samping" href="' . e(url('pages/logout.php?csrf_token=' . rawurlencode(csrf_token()))) . '">' . ikon('keluar', 20) . '<span>Keluar</span></a></div></aside>';
        echo '<button class="drawer-backdrop" type="button" data-tutup-sidebar aria-label="Tutup navigasi"></button>';
    }

    echo '<div class="konten-utama"><header class="kepala-aplikasi">';
    if ($sidebar) {
        echo '<button class="tombol-menu" type="button" data-toggle-sidebar aria-label="Buka navigasi" aria-expanded="false"><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>';
    }
    echo '<a class="merek" href="' . e(url(auth_landing($peran))) . '">';
    echo '<span class="kotak-logo">' . ikon('sekolah', 24) . '</span><span class="teks-merek">SiDiPa<small>' . e($namaSekolah) . '</small></span></a>';
    echo '<div class="kepala-konteks"><span>SiDiPa <span aria-hidden="true">/</span> ' . e(label_peran($peran)) . '</span></div>';
    echo '<div class="kepala-kanan">';
    echo '<span class="status-jaringan" data-status-jaringan hidden role="status"></span>';
    echo '<button type="button" class="tombol-pasang" data-pasang-pwa hidden aria-label="Pasang aplikasi SiDiPa">'
        . ikon('unduh', 20) . '<span>Pasang</span></button>';
    echo '<span class="peran-badge">' . e(label_peran($peran)) . '</span>';
    echo '<a class="tombol-ikon" href="' . e(url('pages/umum/notifikasi.php')) . '" aria-label="Notifikasi' . ($belum > 0 ? ', ' . $belum . ' belum dibaca' : '') . '">';
    echo ikon('lonceng', 22);
    if ($belum > 0) {
        echo '<span class="lencana">' . $belum . '</span>';
    }
    echo '</a>';
    $foto = foto_pengguna((int) ($pengguna['id'] ?? 0));
    $isiAvatar = $foto !== ''
        ? '<img src="' . e(url($foto)) . '" alt="" width="42" height="42">'
        : e(inisial($nama));
    echo '<a class="avatar" href="' . e(url('pages/profil.php')) . '" aria-label="Profil ' . e($nama) . '">' . $isiAvatar . '</a>';
    echo '</div></header><main class="isi-halaman" id="konten">';

    if (empty($opsi['tanpa_judul'])) {
        echo '<div class="kepala-judul"><div><p class="label-kecil">' . e($keterangan !== '' ? $keterangan : 'SiDiPa') . '</p>';
        echo '<h1>' . e($judul) . '</h1></div>';
        if (!empty($opsi['aksi'])) {
            echo '<div class="kepala-aksi">' . $opsi['aksi'] . '</div>';
        }
        echo '</div>';
    }

    foreach (ambil_flash() as $pesan) {
        $jenis = $pesan['jenis'] === 'galat' ? 'galat' : ($pesan['jenis'] === 'info' ? 'info' : 'sukses');
        echo '<div class="pesan pesan-' . $jenis . '" role="status">' . ikon($jenis === 'galat' ? 'peringatan' : 'centang', 20)
            . '<span>' . e($pesan['pesan']) . '</span>'
            . '<button type="button" class="tutup-pesan" data-tutup-pesan aria-label="Tutup pesan">' . ikon('silang', 18) . '</button></div>';
    }
}

/**
 * SATU kotak "Cari siswa" dengan saran otomatis, dipakai semua halaman yang
 * memilih/mencari siswa (model kolom pencarian di menu Scan Masuk / Dhuha).
 * Pencarian terjadi di server lewat api/cari_siswa.php, jadi tidak ada lagi
 * <select> berisi ratusan siswa yang terpotong batas 300/500 baris.
 *
 * Opsi: id, id_nilai, id_saran, id_petunjuk, label, wajib, nama, nilai,
 * teks, placeholder, nilai_dari (id|nis), tampil (nama|nis),
 * mode (pilih|saring|centang), kirim, validasi, centang, daftar,
 * bantuan, gaya_petunjuk, kelas_baris, atribut_tambahan.
 */
function kotak_cari_siswa(array $o = []): void
{
    $id = (string) ($o['id'] ?? 'cari-siswa');
    $idNilai = (string) ($o['id_nilai'] ?? ($id . '-nilai'));
    $idSaran = (string) ($o['id_saran'] ?? ($id . '-saran'));
    $idPetunjuk = (string) ($o['id_petunjuk'] ?? ($id . '-petunjuk'));
    $label = (string) ($o['label'] ?? 'Siswa');
    $wajib = (bool) ($o['wajib'] ?? true);
    $nama = (string) ($o['nama'] ?? 'siswa_id');
    $nilai = (string) ($o['nilai'] ?? '');
    $teks = (string) ($o['teks'] ?? '');
    $placeholder = (string) ($o['placeholder'] ?? 'Ketik NIS atau nama siswa');
    $nilaiDari = (string) ($o['nilai_dari'] ?? 'id');
    $tampil = (string) ($o['tampil'] ?? 'nama');
    $mode = (string) ($o['mode'] ?? 'pilih');
    $bantuan = (string) ($o['bantuan'] ?? 'Ketik NIS atau nama siswa, lalu pilih dari saran.');
    $gayaPetunjuk = (string) ($o['gaya_petunjuk'] ?? 'margin-top:8px');
    $kelasBaris = (string) ($o['kelas_baris'] ?? 'form-baris lebar-penuh');
    $tambahan = (string) ($o['atribut_tambahan'] ?? '');

    $data = ' data-cari-siswa'
        . ' data-endpoint="' . e(url('api/cari_siswa.php')) . '"'
        . ' data-nilai="' . e($nilaiDari) . '"'
        . ' data-tampil="' . e($tampil) . '"'
        . ' data-mode="' . e($mode) . '"'
        . ' data-petunjuk="' . e($idPetunjuk) . '"'
        . ' data-bantuan="' . e($bantuan) . '"';
    if ($mode === 'pilih') {
        $data .= ' data-sasaran="' . e($idNilai) . '"';
    }
    if ($mode === 'centang') {
        $data .= ' data-centang="' . e((string) ($o['centang'] ?? 'siswa_id[]')) . '"'
            . ' data-daftar="' . e((string) ($o['daftar'] ?? '')) . '"';
    }
    foreach (['kirim', 'validasi'] as $kunci) {
        if (isset($o[$kunci])) {
            $data .= ' data-' . $kunci . '="' . e((string) $o[$kunci]) . '"';
        }
    }

    echo $kelasBaris !== '' ? '<div class="' . e($kelasBaris) . '">' : '<div>';
    echo '<label for="' . e($id) . '">' . e($label)
        . ($wajib ? ' <span class="wajib">wajib</span>' : '') . '</label>';
    echo '<div class="pembungkus-saran">';
    echo '<input class="input" type="text" id="' . e($id) . '"'
        . ($mode === 'saring' ? ' name="' . e($nama) . '"' : '')
        . ' value="' . e($teks) . '" placeholder="' . e($placeholder) . '"'
        . ' autocomplete="off" role="combobox" aria-autocomplete="list"'
        . ' aria-expanded="false" aria-haspopup="listbox" aria-controls="' . e($idSaran) . '"'
        . $data . ($wajib ? ' required' : '') . ($tambahan !== '' ? ' ' . $tambahan : '') . '>';
    if ($mode === 'pilih') {
        echo '<input type="hidden" id="' . e($idNilai) . '" name="' . e($nama)
            . '" value="' . e($nilai) . '">';
    }
    echo '<div class="saran-siswa" id="' . e($idSaran)
        . '" role="listbox" aria-label="Saran siswa" hidden></div>';
    echo '</div>';
    echo '<p class="bantuan" id="' . e($idPetunjuk) . '" style="' . e($gayaPetunjuk)
        . '">' . e($bantuan) . '</p>';
    echo '</div>';
}

/**
 * Panel "Catatan siswa pada tanggal ini" — pencegah pencatatan ganda.
 * Diisi lewat api/riwayat_harian.php oleh public/js/riwayat-harian.js
 * begitu guru memilih siswa dan/atau mengubah tanggal. $banyak = true untuk
 * menu Catat banyak siswa (tabel diberi kolom Nama siswa).
 */
function kartu_riwayat_harian(bool $banyak = false): void
{
    echo '<section class="kartu margin-atas" id="kartu-riwayat-harian"'
        . ' data-endpoint="' . e(url('api/riwayat_harian.php')) . '"'
        . ' data-mode="' . ($banyak ? 'banyak' : 'satu') . '"'
        . ' aria-label="Catatan siswa pada tanggal ini">';
    echo '<p class="label-kecil">Catatan siswa pada tanggal ini</p>';
    echo '<p class="bantuan" id="riwayat-status" aria-live="polite">'
        . 'Pilih siswa dan tanggal untuk melihat pelanggaran yang sudah tercatat.</p>';
    echo '<div class="pesan pesan-galat margin-atas" id="riwayat-peringatan" role="alert" hidden></div>';
    echo '<div class="tabel-bungkus margin-atas" id="riwayat-tabel" hidden>';
    echo '<table class="tabel"><thead><tr>';
    if ($banyak) {
        echo '<th>Siswa</th>';
    }
    echo '<th>Jam</th><th>Kejadian</th><th>Aspek</th><th>Poin</th>'
        . '<th>Sumber</th><th>Status</th></tr></thead>';
    echo '<tbody id="riwayat-isi"></tbody></table></div>';
    echo '<p class="bantuan margin-atas">Daftar ini bersifat informasi, bukan pembatas. '
        . 'Catatan yang dibatalkan tetap ditampilkan agar tidak dicatat ulang. '
        . 'Identitas pencatat sengaja tidak ditampilkan.</p>';
    echo '</section>';
}

function halaman_bawah(): void
{
    $peran = auth_peran();
    $aktif = nav_aktif_dari_skrip();
    if ($aktif === '' && $peran === 'siswa'
        && str_contains(strtolower(basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''))), 'sertifikat')) {
        $aktif = 'siswa';
    }
    echo '</main><nav class="nav-bawah" aria-label="Navigasi bawah">';
    foreach (menu_bawah_peran($peran) as $item) {
        $tujuan = $item['url'];
        if ($item['id'] === 'beranda') {
            $tujuan = auth_landing($peran);
        }
        if ($item['id'] === 'siswa' && $peran === 'admin') {
            $tujuan = 'pages/admin/siswa.php';
        }
        $kelas = 'item-bawah' . ($item['id'] === $aktif ? ' aktif' : '');
        echo '<a class="' . $kelas . '"' . ($item['id'] === $aktif ? ' aria-current="page"' : '')
            . ' href="' . e(url($tujuan)) . '">' . ikon($item['ikon'], 22) . '<span>' . e($item['label']) . '</span></a>';
    }
    echo '</nav></div></div><script src="' . e(asset('js/sidipa.js')) . '" defer></script>'
        . '<script src="' . e(asset('js/cari-siswa.js')) . '" defer></script>'
        . '<script src="' . e(asset('js/riwayat-harian.js')) . '" defer></script>'
        . pwa_skrip() . '</body></html>';
}

function label_peran(string $peran): string
{
    return match ($peran) {
        'admin' => 'Admin',
        'guru' => 'Guru',
        'bk' => 'BK',
        'kepsek' => 'Kepala sekolah',
        'siswa' => 'Siswa',
        'wali' => 'Wali murid',
        default => 'Tamu',
    };
}

/** Judul section yang sering dipakai halaman admin. */
function bagian_judul(string $teks, string $keterangan = ''): string
{
    return '<div class="bagian-judul"><h2>' . e($teks) . '</h2>'
        . ($keterangan !== '' ? '<p>' . e($keterangan) . '</p>' : '') . '</div>';
}
