<?php
require __DIR__ . '/../includes/bootstrap.php';
$saya = wajib_login('user');
[$tiket, $berikut] = daftar_tiket($saya['id']);
$judul = 'Tiket Saya';
$folder = 'user';
require __DIR__ . '/../includes/header.php';
?>
<div class="title-row"><h1>Tiket Saya</h1><a class="button" href="<?= e(url('user/buat.php')) ?>">Buat tiket</a></div>
<?php
require __DIR__ . '/../includes/tabel_tiket.php';
require __DIR__ . '/../includes/footer.php';
