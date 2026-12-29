<?php
require __DIR__ . '/includes/bootstrap.php';
$login = login_aktif();
redirect(!$login ? 'login.php' : ($login['peran'] === 'admin' ? 'admin/index.php' : 'user/index.php'));
