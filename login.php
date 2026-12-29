<?php
require __DIR__ . '/includes/bootstrap.php';
$judul = 'Masuk Pelanggan';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    if (coba_login('users', input('email'), (string) ($_POST['password'] ?? ''))) {
        redirect('user/index.php');
    }
    $error = 'Email atau password salah.';
}
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/form_login.php';
?>
    <p>Belum punya akun? <a href="<?= e(url('register.php')) ?>">Daftar</a></p>
    <p><a href="<?= e(url('admin/login.php')) ?>">Masuk sebagai admin</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php';
