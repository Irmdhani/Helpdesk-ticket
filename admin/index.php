<?php
require __DIR__ . '/../includes/bootstrap.php';
wajib_login('admin');
$filter = $_GET['status'] ?? null;
if (!is_string($filter) || !array_key_exists($filter, STATUS_BERIKUTNYA)) {
    $filter = null;
}
[$tiket, $berikut] = daftar_tiket(null, $filter);
$jumlah = query('SELECT status, COUNT(*) FROM tickets GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$judul = 'Semua Tiket';
$folder = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<h1>Semua Tiket</h1>
<nav class="tabs">
    <a class="<?= $filter ? '' : 'active' ?>" href="?">Semua (<?= array_sum($jumlah) ?>)</a>
    <?php foreach (array_keys(STATUS_BERIKUTNYA) as $s): ?>
        <a class="<?= $filter === $s ? 'active' : '' ?>" href="?status=<?= e($s) ?>"><?= e($s) ?> (<?= $jumlah[$s] ?? 0 ?>)</a>
    <?php endforeach ?>
</nav>
<?php
require __DIR__ . '/../includes/tabel_tiket.php';
require __DIR__ . '/../includes/footer.php';
