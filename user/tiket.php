<?php
require __DIR__ . '/../includes/bootstrap.php';
$saya = wajib_login('user');
$tiket = ambil_tiket((int) ($_GET['id'] ?? 0));
// Pelanggan hanya boleh membuka tiket miliknya sendiri.
if (!$tiket || (int) $tiket['user_id'] !== $saya['id']) {
    gagal(404, 'Tiket tidak ditemukan.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $isi = input('pesan');
    if ($isi === '' || mb_strlen($isi) > 5000) {
        $error = 'Tanggapan wajib diisi, maksimal 5000 karakter.';
    } else {
        $ok = simpan_tanggapan((int) $tiket['id'], 'user', $saya['id'], $isi);
        flash($ok ? 'Tanggapan terkirim.' : 'Tiket sudah selesai, tanggapan tidak disimpan.');
        redirect("user/tiket.php?id={$tiket['id']}");
    }
}
$judul = nomor_tiket((int) $tiket['id']);
require __DIR__ . '/../includes/header.php';
?>
<a href="<?= e(url('user/index.php')) ?>">&larr; Tiket saya</a>
<?php
require __DIR__ . '/../includes/detail_tiket.php';
require __DIR__ . '/../includes/footer.php';
