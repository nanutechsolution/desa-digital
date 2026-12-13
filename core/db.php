<?php
// Koneksi PDO SQLite + pembuatan skema & seed awal (otomatis bila DB kosong).
function db() {
    static $pdo = null;
    if ($pdo) return $pdo;
    $path = dirname(__DIR__) . '/database/app.sqlite';
    if (!is_dir(dirname($path))) mkdir(dirname($path), 0777, true);
    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $schema = ['CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT UNIQUE NOT NULL, password_hash TEXT NOT NULL, name TEXT NOT NULL, role TEXT NOT NULL, created_at TEXT DEFAULT (datetime(\'now\',\'localtime\')))', 'CREATE TABLE IF NOT EXISTS login_attempts (username TEXT PRIMARY KEY, attempts INTEGER NOT NULL DEFAULT 0, locked_until TEXT)', 'CREATE TABLE IF NOT EXISTS dusun (id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT, kepala_dusun TEXT, created_at TEXT DEFAULT (datetime(\'now\',\'localtime\')), updated_at TEXT DEFAULT (datetime(\'now\',\'localtime\')))', 'CREATE TABLE IF NOT EXISTS penduduk (id INTEGER PRIMARY KEY AUTOINCREMENT, nama TEXT, nik TEXT, dusun_id INTEGER REFERENCES dusun(id), rt TEXT, rw TEXT, jenis_kelamin TEXT, tanggal_lahir TEXT, pekerjaan TEXT, status TEXT, created_at TEXT DEFAULT (datetime(\'now\',\'localtime\')), updated_at TEXT DEFAULT (datetime(\'now\',\'localtime\')))', 'CREATE TABLE IF NOT EXISTS jenis_surat (id INTEGER PRIMARY KEY AUTOINCREMENT, kode TEXT, nama TEXT, keterangan TEXT, created_at TEXT DEFAULT (datetime(\'now\',\'localtime\')), updated_at TEXT DEFAULT (datetime(\'now\',\'localtime\')))', 'CREATE TABLE IF NOT EXISTS surat (id INTEGER PRIMARY KEY AUTOINCREMENT, nomor TEXT, penduduk_id INTEGER REFERENCES penduduk(id), jenis_surat_id INTEGER REFERENCES jenis_surat(id), keperluan TEXT, tanggal TEXT, petugas TEXT, created_at TEXT DEFAULT (datetime(\'now\',\'localtime\')), updated_at TEXT DEFAULT (datetime(\'now\',\'localtime\')))', 'CREATE TABLE IF NOT EXISTS pengumuman (id INTEGER PRIMARY KEY AUTOINCREMENT, judul TEXT, isi TEXT, tanggal TEXT, status TEXT, created_at TEXT DEFAULT (datetime(\'now\',\'localtime\')), updated_at TEXT DEFAULT (datetime(\'now\',\'localtime\')))'];
    foreach ($schema as $sql) $pdo->exec($sql);
    $ada = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($ada === 0) {
        $users = [['username' => 'admin', 'password' => 'admin123', 'name' => 'Kepala Desa', 'role' => 'admin'], ['username' => 'staff', 'password' => 'staff123', 'name' => 'Siti Operator', 'role' => 'operator']];
        $st = $pdo->prepare('INSERT INTO users (username, password_hash, name, role) VALUES (?, ?, ?, ?)');
        foreach ($users as $u) $st->execute([$u['username'], password_hash($u['password'], PASSWORD_DEFAULT), $u['name'], $u['role']]);
        $seed = ['dusun' => [['nama' => 'Krajan', 'kepala_dusun' => 'Bapak Wahyu'], ['nama' => 'Cempaka', 'kepala_dusun' => 'Ibu Lastri'], ['nama' => 'Sumberjo', 'kepala_dusun' => 'Bapak Kasim']], 'penduduk' => [['nama' => 'Agus Salim', 'nik' => '3322011505800001', 'dusun_id' => 1, 'rt' => '001', 'rw' => '001', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1980-05-15', 'pekerjaan' => 'Petani', 'status' => 'Tetap'], ['nama' => 'Maria Ulfa', 'nik' => '3322014506880002', 'dusun_id' => 1, 'rt' => '002', 'rw' => '001', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1988-06-04', 'pekerjaan' => 'Guru', 'status' => 'Tetap'], ['nama' => 'Slamet Riyadi', 'nik' => '3322011001920003', 'dusun_id' => 2, 'rt' => '003', 'rw' => '002', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1992-01-10', 'pekerjaan' => 'Wiraswasta', 'status' => 'Tetap'], ['nama' => 'Dewi Anggraini', 'nik' => '3322015508950004', 'dusun_id' => 2, 'rt' => '004', 'rw' => '002', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1995-08-15', 'pekerjaan' => 'Perawat', 'status' => 'Tetap'], ['nama' => 'Joko Prasetyo', 'nik' => '3322012203750005', 'dusun_id' => 3, 'rt' => '005', 'rw' => '003', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1975-03-22', 'pekerjaan' => 'Buruh Tani', 'status' => 'Tetap'], ['nama' => 'Fitri Handayani', 'nik' => '3322016509990006', 'dusun_id' => 3, 'rt' => '006', 'rw' => '003', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1999-09-25', 'pekerjaan' => 'Mahasiswa', 'status' => 'Pendatang']], 'jenis_surat' => [['kode' => '470', 'nama' => 'Surat Keterangan Domisili', 'keterangan' => 'Keterangan tempat tinggal warga'], ['kode' => '471', 'nama' => 'Surat Keterangan Usaha', 'keterangan' => 'Bagi warga pemilik usaha'], ['kode' => '472', 'nama' => 'Surat Keterangan Tidak Mampu', 'keterangan' => 'Syarat layanan sosial dan pendidikan'], ['kode' => '474', 'nama' => 'Surat Pengantar SKCK', 'keterangan' => 'Pengantar ke kepolisian']], 'pengumuman' => [['judul' => 'Musyawarah Dusun Krajan', 'isi' => 'Musyawarah dusun dilaksanakan Sabtu pukul 19.30 di balai dusun. Kehadiran perangkat RT/RW diharapkan.', 'tanggal' => '2026-12-10', 'status' => 'Terbit'], ['judul' => 'Penyaluran Bantuan Pangan', 'isi' => 'Penyaluran bantuan pangan bulan ini di balai desa pukul 09.00. Warga penerima membawa undangan dan KTP.', 'tanggal' => '2026-12-12', 'status' => 'Terbit']]];
        foreach ($seed as $tbl => $rows) {
            foreach ($rows as $row) {
                $cols = array_keys($row);
                $sql = 'INSERT INTO ' . $tbl . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
                $pdo->prepare($sql)->execute(array_values($row));
            }
        }
    }
    return $pdo;
}
function q_count($table, $where = '', $params = []) {
    $sql = 'SELECT COUNT(*) FROM ' . $table . ($where ? ' WHERE ' . $where : '');
    $st = db()->prepare($sql); $st->execute($params); return (int)$st->fetchColumn();
}
function q_all($sql, $params = []) { $st = db()->prepare($sql); $st->execute($params); return $st->fetchAll(); }
function q_one($sql, $params = []) { $r = q_all($sql, $params); return $r[0] ?? null; }
