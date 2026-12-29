<?php $login = login_aktif(); $notif = flash(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul ?? 'Helpdesk') ?> | Helpdesk Tiket</title>
    <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e(url()) ?>">Helpdesk Tiket</a>
    <?php if ($login): ?>
        <form method="post" action="<?= e(url('logout.php')) ?>">
            <?= csrf_field() ?>
            <span><?= e($login['nama']) ?> (<?= $login['peran'] === 'admin' ? 'Admin' : 'Pelanggan' ?>)</span>
            <button class="link">Keluar</button>
        </form>
    <?php endif ?>
</header>
<main>
<?php if ($notif): ?><p class="alert info" role="status"><?= e($notif) ?></p><?php endif ?>
<?php if (!empty($error)): ?><p class="alert error" role="alert"><?= e($error) ?></p><?php endif ?>
