<?php
require_once __DIR__ . '/../includes/admin_auth.php';

$error = '';
$portal = ($_GET['portal'] ?? '') === 'admin' ? 'admin' : '';
if (admin_authenticated()) {
    header('Location: dashboard.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $portal = 'admin';
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($email !== '' && $password !== '' && admin_login($email, $password)) {
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid administrator email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Forest Peak Cabana</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="login-page">
  <main class="login-card">
    <section class="login-visual">
      <div class="login-system"><i></i><span>System Active · Node 04</span><small>RESORT OS v3.8</small></div>
      <div class="login-quote"><b></b><h2>“Sanctuary Management &amp; Operations — Elevating guest experiences across all 32 private forest cabanas.”</h2><div><span><strong>32/32</strong><small>Occupancy Tracked</small></span><span><strong>99.8%</strong><small>Guest Sentiment</small></span><span><strong>4 min</strong><small>Avg Request SLA</small></span></div></div>
      <small class="login-security"><span class="material-symbols-outlined">shield</span>Encrypted Biometric Handshake Ready</small>
    </section>
    <section class="login-console">
      <div class="login-heading"><div class="login-brand"><span class="material-symbols-outlined">forest</span></div><div><strong>FOREST PEAK CABANA</strong><small><?= $portal === 'admin' ? 'Administrator Portal' : 'Secure Access Portal' ?></small></div><span class="live-status"><i></i>Highlands Cloud Live</span></div>
      <?php if ($portal !== 'admin'): ?>
      <div class="login-copy"><h1>Choose Your Portal</h1><p>Select the workspace that matches your account.</p></div>
      <div class="portal-choice">
        <a class="admin-button admin-button-primary" href="?portal=admin"><span class="material-symbols-outlined">admin_panel_settings</span>Administrator Login</a>
        <a class="admin-button portal-choice-secondary" href="../staff/login.php"><span class="material-symbols-outlined">badge</span>Staff Login</a>
      </div>
      <?php else: ?>
      <div class="login-copy"><h1>Administrator Access</h1><p>Authenticate your administrator identity to manage the resort.</p></div>
      <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post" class="login-form">
        <?= csrf_input() ?>
        <input type="hidden" name="portal" value="admin">
        <label>Email Address<input name="email" type="text" inputmode="email" autocomplete="username" required autofocus></label>
        <label>Password<div class="password-field"><input id="admin-password" name="password" type="password" autocomplete="current-password" required><button type="button" id="toggle-password" aria-label="Show password"><span class="material-symbols-outlined">visibility</span></button></div></label>
        <button class="admin-button admin-button-primary" type="submit">Sign In to Admin Dashboard <span class="material-symbols-outlined">arrow_forward</span></button>
      </form>
      <a class="admin-button portal-return" href="login.php"><span class="material-symbols-outlined">arrow_back</span>Choose another portal</a>
      <p class="login-help">Contact the system owner for password assistance.</p>
      <?php endif; ?>
    </section>
  </main>
  <script>
    document.getElementById('toggle-password')?.addEventListener('click', event => {
      const input = document.getElementById('admin-password');
      const button = event.currentTarget;
      const visible = input.type === 'text';
      input.type = visible ? 'password' : 'text';
      button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
      button.querySelector('span').textContent = visible ? 'visibility' : 'visibility_off';
    });
  </script>
</body>
</html>
