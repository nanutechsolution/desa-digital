<?php
function dashboard_render() {
    layout_header('Dashboard', 'dashboard');
    page_head('Dashboard DesaDigital', 'Ringkasan administrasi desa.', '<a class="btn btn-utama" href="?r=custom&c=buat_surat">Buat Surat</a> <a class="btn btn-hantu" href="?r=laporan">Laporan</a>');
    $bulan = date('Y-m');
    echo '<div class="stat-grid">';
    echo stat_card('Total penduduk', num(q_count('penduduk')), q_count('penduduk', "jenis_kelamin = 'Laki-laki'") . ' laki-laki · ' . q_count('penduduk', "jenis_kelamin = 'Perempuan'") . ' perempuan');
    echo stat_card('Surat bulan ini', num(q_count('surat', 'substr(tanggal,1,7) = ?', [$bulan])), 'layanan administrasi');
    echo stat_card('Pengumuman terbit', num(q_count('pengumuman', "status = 'Terbit'")), 'informasi warga');
    echo stat_card('Dusun tercatat', num(q_count('dusun')), 'wilayah desa');
    echo '</div>';
    echo '<div class="grid-2"><div class="kartu"><h3>Surat terakhir terbit</h3>';
    $rows = q_all('SELECT s.*, p.nama pnama, j.nama jnama FROM surat s JOIN penduduk p ON p.id = s.penduduk_id JOIN jenis_surat j ON j.id = s.jenis_surat_id ORDER BY s.id DESC LIMIT 8');
    if (!$rows) echo '<p class="muted">Belum ada surat diterbitkan.</p>'; else {
        echo '<table class="tabel"><thead><tr><th>Nomor</th><th>Warga</th><th>Jenis</th></tr></thead><tbody>';
        foreach ($rows as $r) echo '<tr><td>' . e($r['nomor']) . '</td><td>' . e($r['pnama']) . '</td><td>' . e($r['jnama']) . '</td></tr>';
        echo '</tbody></table>';
    }
    echo '</div><div class="kartu"><h3>Pengumuman terbaru</h3><ul>';
    $rows = q_all("SELECT * FROM pengumuman WHERE status = 'Terbit' ORDER BY id DESC LIMIT 5");
    if (!$rows) echo '<p class="muted">Belum ada pengumuman.</p>';
    foreach ($rows as $r) echo '<li><b>' . e($r['judul']) . '</b><br><span class="muted">' . e($r['isi']) . '</span></li>';
    echo '</ul></div></div>';
    layout_footer();
}
