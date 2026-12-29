<?php /* Butuh: $tiket, $berikut, $folder ('user' / 'admin'), $filter (opsional) */ ?>
<?php if (!$tiket): ?>
    <p class="empty">Belum ada tiket.</p>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead><tr>
        <th>Nomor</th><th>Judul</th>
        <?php if ($folder === 'admin'): ?><th>Pelanggan</th><?php endif ?>
        <th>Kategori</th><th>Status</th><th>Dibuat</th>
    </tr></thead>
    <tbody>
    <?php foreach ($tiket as $t): ?>
        <tr>
            <td><?= nomor_tiket((int) $t['id']) ?></td>
            <td><a href="<?= e(url("$folder/tiket.php?id={$t['id']}")) ?>"><?= e($t['judul']) ?></a></td>
            <?php if ($folder === 'admin'): ?><td><?= e($t['pelanggan']) ?></td><?php endif ?>
            <td><?= e($t['kategori']) ?></td>
            <td><?= badge($t['status']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
<?php endif ?>
<?php if ($berikut): ?>
    <p><a href="?<?= e(http_build_query(array_filter(['status' => $filter ?? null, 'sebelum' => $berikut]))) ?>">Tiket lebih lama &rarr;</a></p>
<?php endif ?>
