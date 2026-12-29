<?php
require __DIR__ . '/../includes/bootstrap.php';
$judul = 'Masuk Admin';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    if (coba_login('admins', input('email'), (string) ($_POST['password'] ?? ''))) {
        redirect('admin/index.php');
    }
    $error = 'Email atau password salah.';
}
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/form_login.php';
?>
    <p><a href="<?= e(url('login.php')) ?>">Masuk sebagai pelanggan</a></p>
</div>
<?php require __DIR__ . '/../includes/footer.php';
