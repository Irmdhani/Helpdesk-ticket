<?php
require __DIR__ . '/../includes/bootstrap.php';
$saya = wajib_login('user');
$judul = 'Buat Tiket';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $judulTiket = input('judul');
    $keluhan = input('keluhan');
    if ($judulTiket === '' || mb_strlen($judulTiket) > 150) {
        $error = 'Judul wajib diisi, maksimal 150 karakter.';
    } elseif (!in_array(input('kategori'), KATEGORI, true)) {
        $error = 'Pilih kategori yang tersedia.';
    } elseif ($keluhan === '' || mb_strlen($keluhan) > 5000) {
        $error = 'Keluhan wajib diisi, maksimal 5000 karakter.';
    } else {
        query('INSERT INTO tickets (user_id, judul, kategori, keluhan) VALUES (?, ?, ?, ?)', [$saya['id'], $judulTiket, input('kategori'), $keluhan]);
        $id = (int) db()->lastInsertId();
        flash('Tiket ' . nomor_tiket($id) . ' berhasil dibuat.');
        redirect("user/tiket.php?id=$id");
    }
}
require __DIR__ . '/../includes/header.php';
?>
<a href="<?= e(url('user/index.php')) ?>">&larr; Tiket saya</a>
<form method="post" class="card">
    <h1>Buat Tiket</h1>
    <?= csrf_field() ?>
    <label>Judul <input name="judul" maxlength="150" value="<?= e(input('judul')) ?>" required></label>
    <label>Kategori
        <select name="kategori" required>
            <option value="">Pilih kategori</option>
            <?php foreach (KATEGORI as $k): ?>
                <option <?= input('kategori') === $k ? 'selected' : '' ?>><?= e($k) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <label>Keluhan <textarea name="keluhan" rows="6" maxlength="5000" required><?= e(input('keluhan')) ?></textarea></label>
    <button>Kirim tiket</button>
</form>
<?php require __DIR__ . '/../includes/footer.php';
