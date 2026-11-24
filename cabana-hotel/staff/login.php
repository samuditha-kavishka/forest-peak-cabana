<?php
require_once __DIR__ . '/../includes/staff_auth.php';

$error = '';
if (staff_authenticated()) {
    header('Location: dashboard.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    unset($_SESSION['staff_id'], $_SESSION['staff_name'], $_SESSION['staff_role'], $_SESSION['staff_authenticated']);
    $identifier = trim((string)($_POST['identifier'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($identifier === '' || $password === '' || !staff_login($identifier, $password)) {
        $error = 'Invalid staff ID/email or password.';
    } else {
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff Login — Forest Peak Cabana</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
  <link rel="stylesheet" href="../admin/assets/admin.css?v=staff-auth-1">
</head>
<body class="login-page">
  <main class="login-card">
    <section class="login-visual">
      <div class="login-system"><i></i><span>Staff Operations · Node 04</span><small>RESORT OS v3.8</small></div>
      <div class="login-quote"><b></b><h2>“Delivering calm, precise service across every Forest Peak stay.”</h2><div><span><strong>LIVE</strong><small>Operations Status</small></span><span><strong>24/7</strong><small>Guest Support</small></span><span><strong>SECURE</strong><small>Staff Access</small></span></div></div>
      <small class="login-security"><span class="material-symbols-outlined">shield</span>Protected staff workspace</small>
    </section>
    <section class="login-console">
      <div class="login-heading"><div class="login-brand"><span class="material-symbols-outlined">forest</span></div><div><strong>FOREST PEAK CABANA</strong><small>Staff Operations Portal</small></div><span class="live-status"><i></i>Operations Live</span></div>
      <div class="login-copy"><h1>Staff Portal Access</h1><p>Sign in to manage daily guest and room operations.</p></div>
      <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <form method="post" class="login-form">
        <?= csrf_input() ?>
        <label>Staff ID or Email Address<input name="identifier" autocomplete="username" required autofocus></label>
        <label>Password<div class="password-field"><input id="staff-password" name="password" type="password" autocomplete="current-password" required><button type="button" id="toggle-password" aria-label="Show password"><span class="material-symbols-outlined">visibility</span></button></div></label>
        <button class="admin-button admin-button-primary" type="submit">Sign In to Staff Dashboard <span class="material-symbols-outlined">arrow_forward</span></button>
      </form>
      <a class="admin-button portal-return" href="../admin/login.php"><span class="material-symbols-outlined">arrow_back</span>Choose another portal</a>
      <p class="login-help">Contact an administrator for password assistance.</p>
    </section>
  </main>
  <script>
    document.getElementById('toggle-password')?.addEventListener('click', event => {
      const input = document.getElementById('staff-password');
      const visible = input.type === 'text';
      input.type = visible ? 'password' : 'text';
      event.currentTarget.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
      event.currentTarget.querySelector('span').textContent = visible ? 'visibility' : 'visibility_off';
    });
  </script>
</body>
</html>
