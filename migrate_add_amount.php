<?php
// migrate_add_amount.php - One-time migration to add 'amount' column to gym_forms
// Run this once by visiting http://localhost/development/Project2/migrate_add_amount.php

declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/db.php';

$mysqli = db_get_connection();
$messages = [];
$errors = [];

try {
    // Check if column exists
    $db = $mysqli->real_escape_string(DB_NAME);
    $sql = "SELECT COUNT(*) AS c FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '{$db}' AND TABLE_NAME = 'gym_forms' AND COLUMN_NAME = 'amount'";
    $res = $mysqli->query($sql);
    $exists = false;
    if ($res) {
        $row = $res->fetch_assoc();
        $exists = ((int)($row['c'] ?? 0)) > 0;
        $res->free();
    }

    if ($exists) {
        $messages[] = "Column 'amount' already exists in gym_forms. No action taken.";
    } else {
        // Add column after duration
        $alter = "ALTER TABLE gym_forms ADD COLUMN amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER duration";
        if ($mysqli->query($alter)) {
            $messages[] = "Column 'amount' added to gym_forms successfully.";
        } else {
            $errors[] = 'Failed to add column: ' . htmlspecialchars($mysqli->error);
        }
    }
} catch (Throwable $e) {
    $errors[] = 'Migration error: ' . htmlspecialchars($e->getMessage());
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Migration - Add amount to gym_forms</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <div class="card">
      <h2>Migration Result</h2>
      <?php if (!empty($messages)): ?>
        <ul>
          <?php foreach ($messages as $m): ?>
            <li style="color:#34d399;">✔ <?= htmlspecialchars($m) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
        <h3>Errors</h3>
        <ul>
          <?php foreach ($errors as $e): ?>
            <li style="color:#f87171;">✖ <?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p>The database is ready for the new 'amount' field.</p>
      <?php endif; ?>
      <div class="actions">
        <a class="btn secondary" href="index.php">Go to Form</a>
        <a class="btn secondary" href="admin.php">Go to Admin</a>
      </div>
    </div>
  </div>
</body>
</html>
