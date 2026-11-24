<?php
$userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
$userBookings = [];
if ($userId) {
    $stmt = db()->prepare('SELECT b.*, r.name AS room_name FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.user_id = :user_id ORDER BY b.created_at DESC');
    $stmt->execute(['user_id' => $userId]);
    $userBookings = $stmt->fetchAll();
}
?>
<section class="container account-page">
  <?php if (isset($_GET['registered'])): ?><div class="booking-success">Your account was created successfully.</div><?php endif; ?>
  <?php if (isset($_GET['login'])): ?><div class="booking-success">Welcome back, <?= htmlspecialchars((string)($_SESSION['user_name'] ?? 'guest')) ?>.</div><?php endif; ?>
  <?php if (isset($_GET['logout'])): ?><div class="booking-success">You have been signed out.</div><?php endif; ?>
  <div class="booking-heading"><span class="kicker">Guest Portal</span><h1>My Stay</h1></div>
  <?php if ($userId): ?>
    <div class="form-card">
      <h2>Welcome, <?= htmlspecialchars((string)($_SESSION['user_name'] ?? 'Guest')) ?></h2>
      <form method="post" action="backend/auth/logout.php"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"><button class="button button-primary" type="submit">Sign Out</button></form>
    </div>
    <div class="form-card">
      <h2>Booking History</h2>
      <?php if (!$userBookings): ?><p>No bookings are linked to this account yet.</p><?php else: ?>
        <?php foreach ($userBookings as $booking): ?>
          <p><strong><?= htmlspecialchars($booking['room_name']) ?></strong> · <?= htmlspecialchars($booking['checkin']) ?> to <?= htmlspecialchars($booking['checkout']) ?> · <?= format_lkr((float)$booking['total']) ?> · <?= htmlspecialchars($booking['status']) ?></p>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="booking-main">
      <div class="form-card"><h2>Sign In</h2><form method="post" action="backend/auth/login.php"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"><label>Email Address<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="button button-primary" type="submit">Sign In</button></form></div>
      <div class="form-card"><h2>Create Account</h2><form method="post" action="backend/auth/register.php"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"><label>Full Name<input name="full_name" maxlength="191" required></label><label>Email Address<input type="email" name="email" maxlength="191" required></label><label>Phone<input name="phone" maxlength="50"></label><label>Password<input type="password" name="password" minlength="8" maxlength="255" required></label><button class="button button-primary" type="submit">Create Account</button></form></div>
    </div>
  <?php endif; ?>
</section>
