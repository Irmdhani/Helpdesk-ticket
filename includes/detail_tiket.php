<?php
/* Butuh: $tiket. Menampilkan isi tiket, tanggapan, dan riwayat status. */
$tanggapan = query(
    'SELECT r.*, a.nama AS nama_admin, u.nama AS nama_user FROM ticket_replies r
     LEFT JOIN admins a ON a.id = r.admin_id LEFT JOIN users u ON u.id = r.user_id
     WHERE r.ticket_id = ? ORDER BY r.id',
    [$tiket['id']]
)->fetchAll();
$riwayat = query(
    'SELECT l.*, a.nama FROM ticket_status_logs l JOIN admins a ON a.id = l.admin_id WHERE l.ticket_id = ? ORDER BY l.id',
    [$tiket['id']]
)->fetchAll();
?>
<div class="card">
    <p class="muted"><?= nomor_tiket((int) $tiket['id']) ?> &middot; <?= e($tiket['kategori']) ?> &middot; <?= e($tiket['pelanggan']) ?> &middot; <?= date('d/m/Y H:i', strtotime($tiket['created_at'])) ?></p>
    <h1><?= e($tiket['judul']) ?> <?= badge($tiket['status']) ?></h1>
    <p class="text"><?= e($tiket['keluhan']) ?></p>
    <?php if ($riwayat): ?>
        <h2>Riwayat status</h2>
        <ul class="muted">
        <?php foreach ($riwayat as $r): ?>
            <li><?= e($r['status_lama']) ?> &rarr; <?= e($r['status_baru']) ?>, <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?> oleh <?= e($r['nama']) ?></li>
        <?php endforeach ?>
        </ul>
    <?php endif ?>
</div>
<h2>Tanggapan</h2>
<?php if (!$tanggapan): ?><p class="empty">Belum ada tanggapan.</p><?php endif ?>
<?php foreach ($tanggapan as $r): ?>
    <div class="card reply <?= $r['admin_id'] ? 'from-admin' : '' ?>">
        <p class="muted"><strong><?= e($r['nama_admin'] ?? $r['nama_user']) ?></strong> (<?= $r['admin_id'] ? 'Admin' : 'Pelanggan' ?>) &middot; <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></p>
        <p class="text"><?= e($r['pesan']) ?></p>
    </div>
<?php endforeach ?>
<?php if ($tiket['status'] === 'Selesai'): ?>
    <p class="empty">Tiket sudah selesai dan tidak menerima tanggapan baru.</p>
<?php else: ?>
    <form method="post" class="card">
        <?= csrf_field() ?>
        <label>Tulis tanggapan <textarea name="pesan" rows="4" maxlength="5000" required></textarea></label>
        <button name="aksi" value="tanggapi">Kirim tanggapan</button>
    </form>
<?php endif ?>
