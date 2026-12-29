<?php
require __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $_SESSION = [];
    session_regenerate_id(true);
}
redirect('login.php');
