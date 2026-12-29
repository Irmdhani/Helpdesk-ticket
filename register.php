<?php
require __DIR__ . '/includes/bootstrap.php';
$judul = 'Daftar Akun Pelanggan';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = input('nama');
    $email = input('email');
    $password = (string) ($_POST['password'] ?? '');
    if ($nama === '' || mb_strlen($nama) > 100) {
        $error = 'Nama wajib diisi, maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Password harus 8 sampai 72 karakter.';
    } else {
        try {
            query('INSERT INTO users (nama, email, password) VALUES (?, ?, ?)', [$nama, $email, password_hash($password, PASSWORD_BCRYPT, OPSI_HASH)]);
            masuk('user', (int) db()->lastInsertId(), $nama);
            flash('Akun berhasil dibuat.');
            redirect('user/index.php');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) !== 1062) { // 1062 = data unik sudah ada
                throw $e;
            }
            $error = 'Email sudah terdaftar.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="card narrow">
    <h1><?= e($judul) ?></h1>
    <form method="post">
        <?= csrf_field() ?>
        <label>Nama <input name="nama" maxlength="100" value="<?= e(input('nama')) ?>" required></label>
        <label>Email <input type="email" name="email" maxlength="150" value="<?= e(input('email')) ?>" required></label>
        <label>Password (minimal 8 karakter) <input type="password" name="password" minlength="8" maxlength="72" required></label>
        <button>Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="<?= e(url('login.php')) ?>">Masuk</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php';
