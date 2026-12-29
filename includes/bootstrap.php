<?php
declare(strict_types=1);

// Dimuat di awal setiap halaman: session, koneksi database, dan fungsi bantu.
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

// Alur status tiket: hanya boleh maju satu langkah.
const STATUS_BERIKUTNYA = ['Baru' => 'Diproses', 'Diproses' => 'Selesai', 'Selesai' => null];
const KATEGORI = ['Teknis', 'Tagihan', 'Akun', 'Lainnya'];
const PER_HALAMAN = 10;
const OPSI_HASH = ['cost' => 12];

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = require __DIR__ . '/../config/database.php';
        try {
            $pdo = new PDO(
                "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4",
                $c['user'],
                $c['pass'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Koneksi database gagal. Periksa config/database.php.');
        }
    }
    return $pdo;
}

function query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Escape semua teks sebelum ditampilkan (mencegah XSS).
function e(?string $teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Alamat dasar aplikasi, agar tetap jalan di dalam subfolder htdocs.
function url(string $path = ''): string
{
    $root = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT']));
    $app  = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    $base = stripos($app, $root) === 0 ? trim(substr($app, strlen($root)), '/') : '';
    return ($base === '' ? '' : '/' . $base) . '/' . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function gagal(int $kode, string $pesan): never
{
    http_response_code($kode);
    $judul = 'Terjadi kesalahan';
    require __DIR__ . '/header.php';
    echo '<div class="card"><h1>' . e($pesan) . '</h1><a href="' . e(url()) . '">Kembali ke beranda</a></div>';
    require __DIR__ . '/footer.php';
    exit;
}

function input(string $nama): string
{
    $nilai = $_POST[$nama] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

function flash(?string $pesan = null): ?string
{
    if ($pesan !== null) {
        $_SESSION['flash'] = $pesan;
        return null;
    }
    $isi = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $isi;
}

// ---------- CSRF ----------
function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function cek_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', input('csrf')) || input('csrf') === '') {
        gagal(403, 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// ---------- Login ----------
// $tabel hanya diisi 'admins' atau 'users' dari kode, tidak pernah dari input.
function coba_login(string $tabel, string $email, string $password): bool
{
    $akun = query("SELECT id, nama, password FROM $tabel WHERE email = ?", [$email])->fetch();
    // Jika email tidak ada, tetap verifikasi ke hash palsu supaya waktu respons
    // tidak membocorkan email mana yang terdaftar.
    $hash = $akun['password'] ?? '$2y$12$' . str_repeat('a', 53);
    if (!password_verify($password, $hash) || !$akun) {
        return false;
    }
    masuk($tabel === 'admins' ? 'admin' : 'user', (int) $akun['id'], $akun['nama']);
    return true;
}

function masuk(string $peran, int $id, string $nama): void
{
    session_regenerate_id(true); // mencegah session fixation
    $_SESSION['login'] = ['peran' => $peran, 'id' => $id, 'nama' => $nama];
}

function login_aktif(): ?array
{
    return $_SESSION['login'] ?? null;
}

function wajib_login(string $peran): array
{
    $login = login_aktif();
    if (!$login || $login['peran'] !== $peran) {
        redirect($peran === 'admin' ? 'admin/login.php' : 'login.php');
    }
    return $login;
}

// ---------- Tiket ----------
function nomor_tiket(int $id): string
{
    return sprintf('TKT-%05d', $id);
}

function badge(string $status): string
{
    return '<span class="badge ' . strtolower($status) . '">' . e($status) . '</span>';
}

/**
 * Daftar tiket terbaru dengan keyset pagination: halaman berikutnya diambil
 * dari ID terakhir yang sudah dilihat, bukan OFFSET, sehingga tiket yang baru
 * masuk tidak menggeser isi halaman.
 *
 * @return array{0: array, 1: ?int} [tiket, penanda halaman berikutnya]
 */
function daftar_tiket(?int $userId = null, ?string $status = null): array
{
    $where = [];
    $params = [];
    if ($userId !== null) {
        $where[] = 't.user_id = ?';
        $params[] = $userId;
    }
    if ($status !== null) {
        $where[] = 't.status = ?';
        $params[] = $status;
    }
    $sebelum = filter_input(INPUT_GET, 'sebelum', FILTER_VALIDATE_INT);
    if ($sebelum) {
        $where[] = 't.id < ?';
        $params[] = $sebelum;
    }
    $sql = 'SELECT t.*, u.nama AS pelanggan FROM tickets t JOIN users u ON u.id = t.user_id'
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
        . ' ORDER BY t.id DESC LIMIT ' . (PER_HALAMAN + 1);
    $tiket = query($sql, $params)->fetchAll();

    $berikut = null;
    if (count($tiket) > PER_HALAMAN) {
        array_pop($tiket);
        $berikut = (int) end($tiket)['id'];
    }
    return [$tiket, $berikut];
}

function ambil_tiket(int $id): array|false
{
    return query(
        'SELECT t.*, u.nama AS pelanggan, u.email FROM tickets t JOIN users u ON u.id = t.user_id WHERE t.id = ?',
        [$id]
    )->fetch();
}

/** Simpan tanggapan; false jika tiket sudah Selesai. */
function simpan_tanggapan(int $tiketId, string $peran, int $pengirimId, string $pesan): bool
{
    $kolom = $peran === 'admin' ? 'admin_id' : 'user_id';
    // Syarat status dicek di query yang sama, jadi aman walau tiket ditutup bersamaan.
    return query(
        "INSERT INTO ticket_replies (ticket_id, $kolom, pesan)
         SELECT id, ?, ? FROM tickets WHERE id = ? AND status <> 'Selesai'",
        [$pengirimId, $pesan, $tiketId]
    )->rowCount() === 1;
}

/** Majukan status satu langkah dan catat riwayatnya dalam satu transaksi. */
function majukan_status(int $tiketId, string $statusLama, int $adminId): bool
{
    $statusBaru = STATUS_BERIKUTNYA[$statusLama] ?? null;
    if ($statusBaru === null) {
        return false;
    }
    db()->beginTransaction();
    try {
        // "AND status = ?" menolak perubahan ganda bila dua admin menekan tombol bersamaan.
        $ubah = query('UPDATE tickets SET status = ? WHERE id = ? AND status = ?', [$statusBaru, $tiketId, $statusLama]);
        if ($ubah->rowCount() !== 1) {
            db()->rollBack();
            return false;
        }
        query(
            'INSERT INTO ticket_status_logs (ticket_id, admin_id, status_lama, status_baru) VALUES (?, ?, ?, ?)',
            [$tiketId, $adminId, $statusLama, $statusBaru]
        );
        db()->commit();
        return true;
    } catch (Throwable $e) {
        db()->rollBack();
        throw $e;
    }
}
