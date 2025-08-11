<?php
require_once __DIR__ . '/config.php';

session_unset();
session_destroy();

$dest = 'login.php';
if (isset($_GET['timeout'])) {
    $dest .= '?timeout=1';
}
header('Location: ' . $dest);
exit;
