<?php
// Pembuatan surat bernomor otomatis + pencarian penduduk.
function desa_buat_surat_form() {
    $penduduk = q_all('SELECT * FROM penduduk ORDER BY nama');
    $jenis = q_all('SELECT * FROM jenis_surat ORDER BY nama');
    layout_header('Buat Surat', 'custom:buat_surat');
    page_head('Buat Surat Keterangan', 'Pilih warga dan jenis surat. Nomor surat dibuat otomatis berurutan per tahun.', '<a class="btn btn-hantu" href="?r=surat">Arsip Surat</a>');
    if (!$penduduk || !$jenis) echo '<div class="alert alert-error">Data penduduk atau jenis surat belum tersedia. Lengkapi dulu di menu Penduduk dan Jenis Surat.</div>';
    echo '<form class="kartu form" method="post" action="?r=custom&c=buat_surat_simpan">' . csrf_field();
    echo '<label class="field"><span>Nama Warga <b class="req">*</b></span><select name="penduduk_id" required><option value="">— Pilih warga —</option>';
    foreach ($penduduk as $p) echo '<option value="' . (int)$p['id'] . '">' . e($p['nama']) . ' (NIK ' . e($p['nik']) . ')</option>';
    echo '</select></label>';
    echo '<label class="field"><span>Jenis Surat <b class="req">*</b></span><select name="jenis_surat_id" required><option value="">— Pilih jenis surat —</option>';
    foreach ($jenis as $j) echo '<option value="' . (int)$j['id'] . '">' . e($j['nama']) . '</option>';
    echo '</select></label>';
    echo '<label class="field"><span>Keperluan <b class="req">*</b></span><input type="text" name="keperluan" required placeholder="mis. Syarat membuat KTP baru"></label>';
    echo '<div class="form-aksi"><button class="btn btn-utama">Terbitkan Surat</button></div></form>';
    layout_footer();
}
function desa_buat_surat_simpan() {
    verify_csrf();
    $pid = (int)($_POST['penduduk_id'] ?? 0);
    $jid = (int)($_POST['jenis_surat_id'] ?? 0);
    $perlu = trim($_POST['keperluan'] ?? '');
    $j = q_one('SELECT * FROM jenis_surat WHERE id = ?', [$jid]);
    $p = q_one('SELECT * FROM penduduk WHERE id = ?', [$pid]);
    if (!$j || !$p || $perlu === '') { flash_set('error', 'Warga, jenis surat, dan keperluan wajib diisi.'); redirect('?r=custom&c=buat_surat'); }
    $tahun = date('Y');
    $seq = (int)(q_one("SELECT COUNT(*) n FROM surat WHERE substr(tanggal,1,4) = ?", [$tahun])['n'] ?? 0) + 1;
    $nomor = ($j['kode'] ?: '470') . '/' . str_pad((string)$seq, 3, '0', STR_PAD_LEFT) . '/DS/' . $tahun;
    db()->prepare('INSERT INTO surat (nomor, penduduk_id, jenis_surat_id, keperluan, tanggal, petugas) VALUES (?,?,?,?,date(\'now\',\'localtime\'),?)')
        ->execute([$nomor, $pid, $jid, $perlu, $_SESSION['name'] ?? '-']);
    flash_set('ok', 'Surat ' . $nomor . ' berhasil diterbitkan untuk ' . $p['nama'] . '.');
    redirect('?r=surat');
}
function desa_cari() {
    $q = trim($_GET['q'] ?? '');
    layout_header('Cari Penduduk', 'custom:cari');
    page_head('Cari Penduduk', 'Cari berdasarkan nama atau nomor NIK untuk verifikasi layanan.', '');
    echo '<form class="toolbar" method="get"><input type="hidden" name="r" value="custom"><input type="hidden" name="c" value="cari"><input type="search" name="q" value="' . e($q) . '" placeholder="Nama atau NIK..."><button class="btn">Cari Penduduk</button></form>';
    if ($q === '') echo '<p class="muted">Ketik kata kunci lalu klik Cari Penduduk.</p>';
    else {
        $rows = q_all('SELECT p.*, d.nama dn FROM penduduk p LEFT JOIN dusun d ON d.id = p.dusun_id WHERE p.nama LIKE ? OR p.nik LIKE ? ORDER BY p.nama LIMIT 20', ['%' . $q . '%', '%' . $q . '%']);
        if (!$rows) echo '<div class="kosong"><h3>Tidak ditemukan</h3><p>Tidak ada penduduk yang cocok dengan kata kunci tersebut.</p></div>';
        else {
            echo '<div class="tabel-wrap"><table class="tabel"><thead><tr><th>NIK</th><th>Nama</th><th>Dusun</th><th>RT/RW</th><th>Pekerjaan</th></tr></thead><tbody>';
            foreach ($rows as $r) echo '<tr><td>' . e($r['nik']) . '</td><td><b>' . e($r['nama']) . '</b></td><td>' . e($r['dn'] ?? '-') . '</td><td>' . e($r['rt']) . '/' . e($r['rw']) . '</td><td>' . e($r['pekerjaan']) . '</td></tr>';
            echo '</tbody></table></div>';
        }
    }
    layout_footer();
}
function custom_laporan() {
    layout_header('Laporan Desa', 'laporan');
    page_head('Laporan Administrasi Desa', 'Penduduk per dusun dan layanan surat bulan ini. Cetak dengan Ctrl+P.', '<button class="btn btn-hantu" onclick="window.print()">Cetak</button>');
    echo '<div class="kartu"><h3>Penduduk per dusun</h3><table class="tabel"><thead><tr><th>Dusun</th><th>Laki-laki</th><th>Perempuan</th><th>Total</th></tr></thead><tbody>';
    $rows = q_all("SELECT d.nama, SUM(CASE WHEN p.jenis_kelamin='Laki-laki' THEN 1 ELSE 0 END) lk, SUM(CASE WHEN p.jenis_kelamin='Perempuan' THEN 1 ELSE 0 END) pr, COUNT(p.id) ttl FROM dusun d LEFT JOIN penduduk p ON p.dusun_id = d.id GROUP BY d.id ORDER BY d.nama");
    foreach ($rows as $r) echo '<tr><td>' . e($r['nama']) . '</td><td>' . num($r['lk']) . '</td><td>' . num($r['pr']) . '</td><td><b>' . num($r['ttl']) . '</b></td></tr>';
    echo '</tbody></table></div>';
    $bulan = date('Y-m');
    echo '<div class="kartu"><h3>Layanan surat bulan ' . tgl($bulan . '-01') . '</h3><table class="tabel"><thead><tr><th>Jenis surat</th><th>Terbit</th></tr></thead><tbody>';
    $rows = q_all("SELECT j.nama, COUNT(s.id) n FROM jenis_surat j LEFT JOIN surat s ON s.jenis_surat_id = j.id AND substr(s.tanggal,1,7) = ? GROUP BY j.id ORDER BY j.nama", [$bulan]);
    foreach ($rows as $r) echo '<tr><td>' . e($r['nama']) . '</td><td>' . num($r['n']) . '</td></tr>';
    echo '</tbody></table></div>';
    layout_footer();
}
function custom_dispatch($c) {
    if ($c === 'buat_surat') desa_buat_surat_form();
    elseif ($c === 'buat_surat_simpan') desa_buat_surat_simpan();
    elseif ($c === 'cari') desa_cari();
    else { flash_set('error', 'Modul tidak ditemukan.'); redirect('?r=dashboard'); }
}
