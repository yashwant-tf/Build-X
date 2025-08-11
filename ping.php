<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');
if (!empty($_SESSION['admin_id'])) {
    $_SESSION['last_activity'] = time();
    echo json_encode(['ok' => true]);
    exit;
}
echo json_encode(['ok' => false]);
