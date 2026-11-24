<?php
require_once __DIR__ . '/../includes/staff_auth.php';
require_staff();

$today = date('Y-m-d');
$todayCheckins = db()->prepare("SELECT b.*, r.name AS room_name FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.checkin = :today AND b.status IN ('confirmed','checked-in') ORDER BY b.checkin");
$todayCheckins->execute(['today' => $today]);
$checkins = $todayCheckins->fetchAll();
$todayCheckouts = db()->prepare("SELECT b.*, r.name AS room_name FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.checkout = :today AND b.status IN ('confirmed','checked-in') ORDER BY b.checkout");
$todayCheckouts->execute(['today' => $today]);
$checkouts = $todayCheckouts->fetchAll();
$inHouse = (int)db()->query("SELECT COALESCE(SUM(adults + children), 0) FROM bookings WHERE status = 'checked-in'")->fetchColumn();
$pendingBookings = (int)db()->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
$pendingRequests = (int)db()->query("SELECT COUNT(*) FROM guest_service_requests WHERE status = 'pending'")->fetchColumn();
$occupiedRooms = (int)db()->query("SELECT COUNT(DISTINCT room_id) FROM bookings WHERE status = 'checked-in'")->fetchColumn();
$totalRooms = (int)db()->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
$maintenanceRooms = (int)db()->query("SELECT COUNT(*) FROM rooms WHERE maintenance_status = 'maintenance'")->fetchColumn();
$availableRooms = max(0, $totalRooms - $occupiedRooms - $maintenanceRooms);
$bookings = db()->query("SELECT b.*, r.name AS room_name FROM bookings b JOIN rooms r ON r.id = b.room_id ORDER BY b.checkin DESC, b.created_at DESC LIMIT 20")->fetchAll();
$rooms = db()->query('SELECT id, name, category, maintenance_status, capacity FROM rooms ORDER BY name')->fetchAll();
$requests = db()->query("SELECT * FROM guest_service_requests WHERE status != 'completed' ORDER BY created_at DESC LIMIT 20")->fetchAll();
$staffId = (int)$_SESSION['staff_id'];
$profileStmt = db()->prepare('SELECT id, full_name, email, role FROM staff WHERE id = :id AND is_active = 1');
$profileStmt->execute(['id' => $staffId]);
$profile = $profileStmt->fetch();
if (!$profile) {
    staff_logout();
    header('Location: login.php');
    exit;
}
$staffName = htmlspecialchars($profile['full_name']);
$staffRole = htmlspecialchars(ucfirst($profile['role']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff Dashboard — Forest Peak Cabana</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
  <link rel="stylesheet" href="../admin/assets/admin.css?v=staff-dashboard-5">
</head>
<body class="staff-dashboard">
  <aside class="sidebar">
    <a class="admin-brand" href="dashboard.php"><span class="brand-icon material-symbols-outlined">forest</span><span>Forest Peak<small>Staff Operations</small></span></a>
    <div class="sidebar-scroll">
      <div class="nav-group"><div class="nav-label">Workspace</div><nav class="admin-nav"><a class="active" href="dashboard.php"><span class="material-symbols-outlined">space_dashboard</span><span>Staff Overview</span></a><a href="#bookings"><span class="material-symbols-outlined">calendar_month</span><span>Booking Operations</span></a><a href="#rooms"><span class="material-symbols-outlined">cabin</span><span>Room Operations</span></a><a href="#guest-services"><span class="material-symbols-outlined">support_agent</span><span>Guest Services</span></a></nav></div>
      <div class="nav-group"><div class="nav-label">Account</div><nav class="admin-nav"><a href="#profile"><span class="material-symbols-outlined">person</span><span>My Profile</span></a></nav></div>
    </div>
    <div class="sidebar-profile"><span class="profile-avatar"><span class="material-symbols-outlined">person</span></span><div><strong><?= $staffName ?></strong><small><?= $staffRole ?></small></div><form method="post" action="logout.php"><?= csrf_input() ?><button type="submit" title="Logout"><span class="material-symbols-outlined">logout</span></button></form></div>
  </aside>
  <div class="admin-shell">
    <header class="admin-topbar"><div class="topbar-profile"><span class="material-symbols-outlined">badge</span><div><strong>Staff Operations</strong><small>Restricted workspace</small></div></div></header>
    <main class="admin-main">
      <?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Changes saved successfully.</div><?php endif; ?>
      <?php if (isset($_GET['error'])): ?><div class="alert alert-error"><?= htmlspecialchars($_GET['error'] === 'password' ? 'Password change failed. Check the current password and requirements.' : 'The requested change could not be completed.') ?></div><?php endif; ?>
      <div class="page-context"><div><span class="estate-status"><i></i> Staff Operations: Active</span><h1>Good morning, <?= $staffName ?></h1><p><?= $staffRole ?> • Daily operations • <?= date('l, F j, Y') ?></p></div></div>
      <section class="stat-grid">
        <article><span class="stat-icon"><span class="material-symbols-outlined">login</span></span><div><small>Today's Check-ins</small><strong><?= count($checkins) ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">logout</span></span><div><small>Today's Check-outs</small><strong><?= count($checkouts) ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">person</span></span><div><small>In-House Guests</small><strong><?= $inHouse ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">task_alt</span></span><div><small>Pending Tasks</small><strong><?= $pendingBookings + $pendingRequests ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">check_circle</span></span><div><small>Available Rooms</small><strong><?= $availableRooms ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">bed</span></span><div><small>Occupied Rooms</small><strong><?= $occupiedRooms ?></strong></div></article>
      </section>
      <section class="admin-card" id="bookings"><div class="card-heading"><div><span class="kicker">Front Desk</span><h2>Booking Operations</h2></div></div><div class="inquiry-table-wrap"><table class="inquiry-table"><thead><tr><th>Guest</th><th>Room</th><th>Dates</th><th>Status</th><th>Operation</th></tr></thead><tbody><?php foreach ($bookings as $booking): ?><tr><td><strong><?= htmlspecialchars($booking['guest_name']) ?></strong><small><?= htmlspecialchars($booking['email']) ?></small></td><td><?= htmlspecialchars($booking['room_name']) ?></td><td><?= htmlspecialchars($booking['checkin']) ?> → <?= htmlspecialchars($booking['checkout']) ?></td><td><?= htmlspecialchars($booking['status']) ?></td><td><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="booking_status"><input type="hidden" name="id" value="<?= (int)$booking['id'] ?>"><select name="status"><option value="checked-in" <?= $booking['status']==='checked-in'?'selected':'' ?>>Check in</option><option value="checked-out" <?= $booking['status']==='checked-out'?'selected':'' ?>>Check out</option></select><button class="inventory-primary" type="submit">Update</button></form></td></tr><?php endforeach; if (!$bookings): ?><tr><td colspan="5">No bookings require attention.</td></tr><?php endif; ?></tbody></table></div></section>
      <section class="admin-card" id="rooms"><div class="card-heading"><div><span class="kicker">Housekeeping</span><h2>Room Operations</h2></div></div><div class="room-admin-grid"><?php foreach ($rooms as $room): ?><article class="room-admin-card"><div><small><?= htmlspecialchars($room['category']) ?> · <?= htmlspecialchars($room['capacity']) ?> guests</small><h3><?= htmlspecialchars($room['name']) ?></h3><p>Current status: <?= htmlspecialchars($room['maintenance_status']) ?></p><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="room_status"><input type="hidden" name="id" value="<?= (int)$room['id'] ?>"><select name="maintenance_status"><option value="available" <?= $room['maintenance_status']==='available'?'selected':'' ?>>Ready / Available</option><option value="maintenance" <?= $room['maintenance_status']==='maintenance'?'selected':'' ?>>Report Maintenance</option></select><button class="inventory-primary" type="submit">Save status</button></form></div></article><?php endforeach; ?></div></section>
      <section class="admin-card" id="guest-services"><div class="card-heading"><div><span class="kicker">Guest Care</span><h2>Guest Service Requests</h2></div></div><div class="inquiry-table-wrap"><table class="inquiry-table"><thead><tr><th>Guest</th><th>Request</th><th>Details</th><th>Status</th><th>Update</th></tr></thead><tbody><?php foreach ($requests as $request): ?><tr><td><?= htmlspecialchars($request['guest_name']) ?></td><td><?= htmlspecialchars($request['request_type']) ?></td><td><?= htmlspecialchars($request['details']) ?></td><td><?= htmlspecialchars($request['status']) ?></td><td><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="service_status"><input type="hidden" name="id" value="<?= (int)$request['id'] ?>"><select name="status"><option value="pending" <?= $request['status']==='pending'?'selected':'' ?>>Pending</option><option value="in-progress" <?= $request['status']==='in-progress'?'selected':'' ?>>In progress</option><option value="completed">Completed</option></select><button class="inventory-primary" type="submit">Update</button></form></td></tr><?php endforeach; if (!$requests): ?><tr><td colspan="5">No open guest service requests.</td></tr><?php endif; ?></tbody></table></div></section>
      <section class="content-admin-grid" id="profile"><section class="admin-card"><div class="card-heading"><div><span class="kicker">Account</span><h2>My Profile</h2></div></div><form method="post" action="actions.php" class="room-edit-form"><?= csrf_input() ?><input type="hidden" name="action" value="update_profile"><label>Full Name<input name="full_name" value="<?= htmlspecialchars($profile['full_name']) ?>" maxlength="191" required></label><label>Email Address<input name="email" type="email" value="<?= htmlspecialchars($profile['email']) ?>" maxlength="191" required></label><button class="inventory-primary" type="submit">Save Profile</button></form></section><section class="admin-card"><div class="card-heading"><div><span class="kicker">Security</span><h2>Change Password</h2></div></div><form method="post" action="actions.php" class="room-edit-form"><?= csrf_input() ?><input type="hidden" name="action" value="change_password"><label>Current Password<input name="current_password" type="password" required></label><label>New Password<input name="new_password" type="password" minlength="8" maxlength="255" required></label><button class="inventory-primary" type="submit">Change Password</button></form></section></section>
    </main>
  </div>
</body>
</html>
