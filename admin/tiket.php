<?php
require __DIR__ . '/../includes/bootstrap.php';
$saya = wajib_login('admin');
$tiket = ambil_tiket((int) ($_GET['id'] ?? 0));
if (!$tiket) {
    gagal(404, 'Tiket tidak ditemukan.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $isi = input('pesan');
    if (input('aksi') === 'status') {
        // Status lama dikirim dari halaman yang dilihat admin, lalu dicocokkan di database.
        $ok = majukan_status((int) $tiket['id'], input('status_lama'), $saya['id']);
        flash($ok ? 'Status tiket diperbarui.' : 'Status sudah berubah sebelumnya. Periksa status terbaru.');
        redirect("admin/tiket.php?id={$tiket['id']}");
    } elseif ($isi === '' || mb_strlen($isi) > 5000) {
        $error = 'Tanggapan wajib diisi, maksimal 5000 karakter.';
    } else {
        $ok = simpan_tanggapan((int) $tiket['id'], 'admin', $saya['id'], $isi);
        flash($ok ? 'Tanggapan terkirim.' : 'Tiket sudah selesai, tanggapan tidak disimpan.');
        redirect("admin/tiket.php?id={$tiket['id']}");
    }
}
$judul = nomor_tiket((int) $tiket['id']);
$berikutnya = STATUS_BERIKUTNYA[$tiket['status']];
require __DIR__ . '/../includes/header.php';
?>
<div class="title-row">
    <a href="<?= e(url('admin/index.php')) ?>">&larr; Semua tiket</a>
    <?php if ($berikutnya): ?>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="status_lama" value="<?= e($tiket['status']) ?>">
            <button name="aksi" value="status">Ubah status ke <?= e($berikutnya) ?></button>
        </form>
    <?php endif ?>
</div>
<?php
require __DIR__ . '/../includes/detail_tiket.php';
require __DIR__ . '/../includes/footer.php';
