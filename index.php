<?php
require_once __DIR__ . '/db.php';

$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic server-side validation
    $sno = trim($_POST['sno'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $form_date = trim($_POST['form_date'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $contact_no = trim($_POST['contact_no'] ?? '');
    $batch = trim($_POST['batch'] ?? '');
    $payment_mode = trim($_POST['payment_mode'] ?? '');

    if ($sno === '' || $full_name === '' || $form_date === '' || $duration === '' || $contact_no === '' || $batch === '' || $payment_mode === '') {
        $errorMsg = 'Please fill out all fields.';
    } elseif (!preg_match('/^\\d{10}$/', $contact_no)) {
        $errorMsg = 'Contact number must be 10 digits.';
    } elseif (!in_array($batch, ['morning', 'evening'], true)) {
        $errorMsg = 'Invalid batch selection.';
    } elseif (!in_array($payment_mode, ['cash', 'online'], true)) {
        $errorMsg = 'Invalid payment mode.';
    } else {
        // Insert into DB
        $mysqli = db_get_connection();
        $stmt = $mysqli->prepare('INSERT INTO gym_forms (sno, full_name, form_date, duration, contact_no, batch, payment_mode) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('sssssss', $sno, $full_name, $form_date, $duration, $contact_no, $batch, $payment_mode);
            if ($stmt->execute()) {
                $successMsg = 'Form submitted successfully!';
            } else {
                $errorMsg = 'Failed to save submission.';
            }
            $stmt->close();
        } else {
            $errorMsg = 'Failed to prepare statement.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gym Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header>
      <div class="brand">Gym Form</div>
      <nav>
        <a class="btn secondary" href="login.php">Admin</a>
      </nav>
    </header>

    <div class="card">
      <h2>Register</h2>
      <p class="muted">Fill in the details below.</p>

      <?php if ($successMsg): ?>
        <div class="alert success"><?= htmlspecialchars($successMsg) ?></div>
      <?php endif; ?>
      <?php if ($errorMsg): ?>
        <div class="alert error"><?= htmlspecialchars($errorMsg) ?></div>
      <?php endif; ?>

      <form method="post" id="gymForm" novalidate>
        <div class="grid">
          <div>
            <label class="label" for="sno">S. No.</label>
            <input class="input" type="text" id="sno" name="sno" required>
          </div>
          <div>
            <label class="label" for="full_name">Full Name</label>
            <input class="input" type="text" id="full_name" name="full_name" required>
          </div>
          <div>
            <label class="label" for="form_date">Date</label>
            <input class="input" type="date" id="form_date" name="form_date" required>
          </div>
          <div>
            <label class="label" for="duration">Duration</label>
            <input class="input" type="text" id="duration" name="duration" placeholder="e.g., 3 months" required>
          </div>
          <div>
            <label class="label" for="contact_no">Contact No.</label>
            <input class="input" type="tel" id="contact_no" name="contact_no" pattern="\\d{10}" placeholder="10-digit number" required>
          </div>
          <div>
            <label class="label" for="batch">Batch</label>
            <select id="batch" name="batch" required>
              <option value="">Select batch</option>
              <option value="morning">Morning</option>
              <option value="evening">Evening</option>
            </select>
          </div>
          <div>
            <label class="label" for="payment_mode">Mode of Payment</label>
            <select id="payment_mode" name="payment_mode" required>
              <option value="">Select payment mode</option>
              <option value="cash">Cash</option>
              <option value="online">Online</option>
            </select>
          </div>
        </div>
        <div class="actions">
          <button type="submit" class="btn">Submit</button>
          <button type="reset" class="btn secondary">Reset</button>
        </div>
      </form>
    </div>

    <footer>Data is stored securely and visible from the admin panel.</footer>
  </div>

  <script>
    // Client-side validation helper
    document.getElementById('gymForm').addEventListener('submit', function(e){
      const tel = document.getElementById('contact_no').value.trim();
      if(!/^\d{10}$/.test(tel)){
        e.preventDefault();
        alert('Contact number must be exactly 10 digits');
      }
    });
  </script>
</body>
</html>
