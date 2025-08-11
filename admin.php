<?php
require_once __DIR__ . '/db.php';

function ensure_admin_authenticated(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
    // Server-side inactivity timeout
    $now = time();
    if (!isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = $now;
    } else {
        if (($now - (int)$_SESSION['last_activity']) > SESSION_TIMEOUT) {
            session_unset();
            session_destroy();
            header('Location: login.php?timeout=1');
            exit;
        }
    }
    $_SESSION['last_activity'] = $now;
}

ensure_admin_authenticated();

// Pagination params
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$mysqli = db_get_connection();

// Count total
$total = 0;
$res = $mysqli->query('SELECT COUNT(*) AS c FROM gym_forms');
if ($res) {
    $row = $res->fetch_assoc();
    $total = (int)($row['c'] ?? 0);
    $res->free();
}
$pages = max(1, (int)ceil($total / $perPage));

// Fetch page
$stmt = $mysqli->prepare('SELECT id, sno, full_name, form_date, duration, contact_no, batch, payment_mode, created_at FROM gym_forms ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?');
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="brand">Admin Dashboard</div>
      <nav class="actions">
        <a class="btn secondary" href="index.php">Form</a>
        <a class="btn danger" href="logout.php">Logout</a>
      </nav>
    </header>

    <div class="card">
      <h2>Submissions</h2>
      <p class="muted">Auto logout after 1 minute of inactivity.</p>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>S. No.</th>
              <th>Full Name</th>
              <th>Date</th>
              <th>Duration</th>
              <th>Contact No.</th>
              <th>Batch</th>
              <th>Payment Mode</th>
              <th>Created</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="9">No records found.</td></tr>
            <?php else: ?>
              <?php foreach ($rows as $r): ?>
                <tr>
                  <td><?= (int)$r['id'] ?></td>
                  <td><?= htmlspecialchars($r['sno']) ?></td>
                  <td><?= htmlspecialchars($r['full_name']) ?></td>
                  <td><?= htmlspecialchars($r['form_date']) ?></td>
                  <td><?= htmlspecialchars($r['duration']) ?></td>
                  <td><?= htmlspecialchars($r['contact_no']) ?></td>
                  <td><?= htmlspecialchars(ucfirst($r['batch'])) ?></td>
                  <td><?= htmlspecialchars(ucfirst($r['payment_mode'])) ?></td>
                  <td><?= htmlspecialchars($r['created_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="actions" style="justify-content:space-between;">
        <div class="muted">Total: <?= (int)$total ?> records</div>
        <div>
          <?php if ($page > 1): ?>
            <a class="btn secondary" href="?page=<?= $page - 1 ?>">Prev</a>
          <?php endif; ?>
          <span class="muted" style="margin:0 8px;">Page <?= $page ?> / <?= $pages ?></span>
          <?php if ($page < $pages): ?>
            <a class="btn secondary" href="?page=<?= $page + 1 ?>">Next</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <footer>Session timeout: <?= (int)SESSION_TIMEOUT ?> seconds.</footer>
  </div>

  <script>
    // Client-side inactivity timer for auto logout
    (function(){
      const TIMEOUT = <?= (int)SESSION_TIMEOUT ?> * 1000; // ms
      let last = Date.now();

      const reset = () => { last = Date.now(); };
      ['click','keydown','mousemove','scroll','touchstart'].forEach(evt => document.addEventListener(evt, reset, {passive:true}));

      setInterval(() => {
        const now = Date.now();
        if (now - last > TIMEOUT) {
          window.location.href = 'logout.php?timeout=1';
        } else {
          // ping to keep server session fresh when active
          fetch('ping.php', {method:'POST', credentials:'same-origin'}).catch(()=>{});
        }
      }, 5000);
    })();
  </script>
</body>
</html>
