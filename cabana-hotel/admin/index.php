<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_admin();

$section = $_GET['section'] ?? 'overview';
$allowed = ['overview','bookings','rooms','inquiries','newsletter','payments','facilities','gallery','reviews','notifications','staff','settings'];
if (!in_array($section, $allowed, true)) $section = 'overview';
if ($section === 'staff' && ($_SESSION['admin_role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Only administrators can manage staff accounts.');
}

$totalRooms = (int)db()->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
$occupiedRooms = (int)db()->query("SELECT COUNT(DISTINCT room_id) FROM bookings WHERE status = 'checked-in'")->fetchColumn();
$maintenanceRooms = (int)db()->query("SELECT COUNT(*) FROM rooms WHERE maintenance_status = 'maintenance'")->fetchColumn();
$stats = [
  'rooms' => $totalRooms,
  'available' => max(0, $totalRooms - $occupiedRooms - $maintenanceRooms),
  'occupied' => $occupiedRooms,
  'maintenance' => $maintenanceRooms,
  'bookings' => (int)db()->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
  'pending_bookings' => (int)db()->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
  'in_house_guests' => (int)db()->query("SELECT COALESCE(SUM(adults + children), 0) FROM bookings WHERE status = 'checked-in'")->fetchColumn(),
  'revenue_mtd' => (float)db()->query("SELECT COALESCE(SUM(total),0) FROM bookings WHERE status != 'cancelled' AND created_at >= DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')")->fetchColumn(),
  'revenue' => (float)db()->query("SELECT COALESCE(SUM(total),0) FROM bookings WHERE status != 'cancelled'")->fetchColumn(),
  'inquiries' => (int)db()->query('SELECT COUNT(*) FROM inquiries')->fetchColumn(),
];
$bookings = db()->query('SELECT b.*, r.name AS room_name FROM bookings b JOIN rooms r ON r.id=b.room_id ORDER BY b.created_at DESC LIMIT 8')->fetchAll();
$allBookings = db()->query('SELECT b.*, r.name AS room_name FROM bookings b JOIN rooms r ON r.id=b.room_id ORDER BY b.created_at DESC')->fetchAll();
$payments = db()->query('SELECT p.*, b.guest_name, r.name AS room_name FROM payments p JOIN bookings b ON b.id = p.booking_id JOIN rooms r ON r.id = b.room_id ORDER BY p.created_at DESC')->fetchAll();
$rooms = db()->query('SELECT * FROM rooms ORDER BY id')->fetchAll();
$inquiries = db()->query('SELECT * FROM inquiries ORDER BY created_at DESC')->fetchAll();
$subscribers = db()->query('SELECT * FROM newsletter ORDER BY created_at DESC')->fetchAll();
$facilities = db()->query('SELECT * FROM facilities ORDER BY id')->fetchAll();
$galleryItems = db()->query('SELECT * FROM gallery ORDER BY id')->fetchAll();
$guestReviews = db()->query('SELECT * FROM reviews ORDER BY id DESC')->fetchAll();
$staffMembers = db()->query('SELECT id, full_name, email, role, is_active, created_at FROM staff ORDER BY full_name')->fetchAll();
if (isset($_GET['read'])) {
  $readId = filter_var($_GET['read'], FILTER_VALIDATE_INT);
  if ($readId) {
    $stmt = db()->prepare('UPDATE notifications SET is_read = 1 WHERE id = :id');
    $stmt->execute(['id'=>$readId]);
  }
}
$notifications = db()->query('SELECT * FROM notifications ORDER BY created_at DESC LIMIT 20')->fetchAll();
$unreadNotifications = (int)db()->query('SELECT COUNT(*) FROM notifications WHERE is_read = 0')->fetchColumn();
$adminRole = (string)($_SESSION['admin_role'] ?? '');
$roleLabel = $adminRole === 'admin' ? 'Administrator' : ucfirst($adminRole);
$adminDisplayName = htmlspecialchars((string)($_SESSION['admin_name'] ?? 'Administrator'));
if ($section === 'settings') {
  $accountStmt = db()->prepare('SELECT id, username, email FROM admins WHERE id = :id AND is_active = 1');
  $accountStmt->execute(['id' => (int)$_SESSION['admin_id']]);
  $adminAccount = $accountStmt->fetch();
  if (!$adminAccount) {
    admin_logout();
    header('Location: login.php');
    exit;
  }
}
$occupancyRate = $stats['rooms'] > 0 ? number_format(($stats['occupied'] / $stats['rooms']) * 100, 1) . '%' : '0%';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — Forest Peak Cabana</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
  <link rel="stylesheet" href="assets/admin.css?v=admin-search-bulk-2">
</head>
<body>
  <aside class="sidebar">
    <a class="admin-brand" href="dashboard.php"><span class="brand-icon material-symbols-outlined">forest</span><span>Forest Peak<small>Cabana Management</small></span></a>
    <div class="sidebar-scroll">
      <div class="nav-group"><div class="nav-label">Dashboard</div><nav class="admin-nav"><a class="<?= $section==='overview'?'active':'' ?>" href="?section=overview"><span class="material-symbols-outlined">space_dashboard</span><span>Overview</span></a></nav></div>
      <div class="nav-group"><div class="nav-label">Management</div><nav class="admin-nav">
        <a class="<?= $section==='rooms'?'active':'' ?>" href="?section=rooms"><span class="material-symbols-outlined">cabin</span><span>Cabana Inventory</span></a>
        <a class="<?= $section==='bookings'?'active':'' ?>" href="?section=bookings"><span class="material-symbols-outlined">calendar_month</span><span>Reservations</span></a>
        <a class="<?= $section==='inquiries'?'active':'' ?>" href="?section=inquiries"><span class="material-symbols-outlined">group</span><span>Guest Directory</span></a>
        <a class="<?= $section==='payments'?'active':'' ?>" href="?section=payments"><span class="material-symbols-outlined">payments</span><span>Financials</span></a>
      </nav></div>
      <div class="nav-group"><div class="nav-label">Content &amp; Hospitality</div><nav class="admin-nav">
        <a class="<?= $section==='facilities'?'active':'' ?>" href="?section=facilities"><span class="material-symbols-outlined">pool</span><span>Facilities</span></a>
        <a class="<?= $section==='gallery'?'active':'' ?>" href="?section=gallery"><span class="material-symbols-outlined">photo_library</span><span>Resort Gallery</span></a>
        <a class="<?= $section==='reviews'?'active':'' ?>" href="?section=reviews"><span class="material-symbols-outlined">reviews</span><span>Guest Reviews</span></a>
      </nav></div>
      <div class="nav-group"><div class="nav-label">System</div><nav class="admin-nav">
        <a class="<?= $section==='newsletter'?'active':'' ?>" href="?section=newsletter"><span class="material-symbols-outlined">campaign</span><span>Newsletter</span></a>
        <?php if (($_SESSION['admin_role'] ?? '') === 'admin'): ?><a class="<?= $section==='staff'?'active':'' ?>" href="?section=staff"><span class="material-symbols-outlined">badge</span><span>Staff Management</span></a><?php endif; ?>
        <a class="<?= $section==='notifications'?'active':'' ?>" href="?section=notifications"><span class="material-symbols-outlined">notifications</span><span>Notifications</span><b class="nav-notification-count"><?= $unreadNotifications ?></b></a>
        <a class="<?= $section==='settings'?'active':'' ?>" href="?section=settings"><span class="material-symbols-outlined">settings</span><span>Settings</span></a>
      </nav></div>
    </div>
    <div class="sidebar-profile"><span class="profile-avatar"><span class="material-symbols-outlined">person</span></span><div><strong><?= $adminDisplayName ?></strong><small><?= htmlspecialchars($roleLabel) ?></small></div><form method="post" action="auth.php"><?= csrf_input() ?><button name="logout" value="1" type="submit" title="Logout"><span class="material-symbols-outlined">logout</span></button></form></div>
  </aside>
  <div class="admin-shell">
    <header class="admin-topbar">
      <label class="admin-search"><span class="material-symbols-outlined">search</span><input id="admin-search-input" type="search" aria-label="Search this section" placeholder="Search this section..."><kbd>Ctrl+K</kbd></label>
      <div class="topbar-actions"><span class="occupancy"><i></i> Resort Occupancy: <?= $occupancyRate ?></span><a class="topbar-button" href="?section=bookings"><span class="material-symbols-outlined">add</span>New Booking</a><div class="notification-menu"><button class="icon-button" id="notification-toggle" type="button" aria-expanded="false"><span class="material-symbols-outlined">notifications</span><?php if($unreadNotifications): ?><b><?= $unreadNotifications ?></b><?php endif; ?></button><div class="notification-popover" id="notification-popover"><div class="notification-head"><div><span class="kicker">Activity</span><h3>Notifications</h3></div>      <form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="mark_notifications_read"><button type="submit">Mark all read</button></form></div><div class="notification-list"><?php foreach(array_slice($notifications,0,6) as $notification): ?><a class="<?= !$notification['is_read']?'unread':'' ?>" href="<?= htmlspecialchars($notification['link']) ?>"><span class="notification-icon material-symbols-outlined"><?= $notification['type']==='booking'?'calendar_month':($notification['type']==='inquiry'?'mail':'notifications') ?></span><div><strong><?= htmlspecialchars($notification['title']) ?></strong><p><?= htmlspecialchars($notification['message']) ?></p><small><?= htmlspecialchars(substr($notification['created_at'],11,5)) ?></small></div></a><?php endforeach; if(!$notifications): ?><p class="empty">No notifications yet.</p><?php endif; ?></div><a class="notification-all" href="?section=notifications">View all notifications</a></div></div><div class="topbar-profile"><span class="material-symbols-outlined">person</span><div><strong><?= $adminDisplayName ?></strong><small>Active</small></div></div></div>
    </header>
  <main class="admin-main">
    <?php
    if (isset($_GET['saved'])) echo '<div class="alert alert-success">Changes saved successfully.</div>';
    if (isset($_GET['error'])) {
      $messages = [
        'invalid'=>'Please review the submitted fields.',
        'duplicate'=>'That username or email address is already in use.',
        'save'=>'The requested change could not be saved.',
        'profile'=>'Enter a valid username and email address.',
        'password'=>'Password change failed. Check the current password and password requirements.',
        'room_in_use'=>'This cabana cannot be deleted because it has active reservations.'
      ];
      echo '<div class="alert alert-error">' . htmlspecialchars($messages[$_GET['error']] ?? 'The requested action could not be completed.') . '</div>';
    }
    if ($section === 'overview'): ?>
      <div class="page-context"><div><span class="estate-status"><i></i> Estate Operations: Optimal</span><h1>Good morning, <?= $adminDisplayName ?></h1><p><?= htmlspecialchars($roleLabel) ?> • Sanctuary Overview • <?= date('l, F j, Y') ?></p></div><div class="context-actions"><time class="date-control" datetime="<?= date('Y-m-d') ?>">Today · <?= date('M j') ?></time><button type="button" id="run-sheet-button"><span class="material-symbols-outlined">print</span>Run Sheet</button><a href="?section=bookings"><span class="material-symbols-outlined">add</span>New Reservation</a></div></div>
      <section class="stat-grid">
        <article><span class="stat-icon"><span class="material-symbols-outlined">hotel</span></span><div><small>Total Rooms</small><strong><?= $stats['rooms'] ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">check_circle</span></span><div><small>Available</small><strong><?= $stats['available'] ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">bed</span></span><div><small>Occupied</small><strong><?= $stats['occupied'] ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">build</span></span><div><small>Maintenance</small><strong><?= $stats['maintenance'] ?></strong><small><?= $stats['maintenance'] === 1 ? 'Room' : 'Rooms' ?> in service</small></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">calendar_month</span></span><div><small>Total Bookings</small><strong><?= $stats['bookings'] ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">pending_actions</span></span><div><small>Pending Bookings</small><strong><?= $stats['pending_bookings'] ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">person</span></span><div><small>In-House Guests</small><strong><?= $stats['in_house_guests'] ?></strong></div></article>
        <article><span class="stat-icon"><span class="material-symbols-outlined">payments</span></span><div><small>Total Revenue MTD</small><strong><?= format_lkr($stats['revenue_mtd']) ?></strong></div></article>
      </section>
      <section class="admin-card"><div class="card-heading"><div><span class="kicker">Recent Activity</span><h2>Latest Reservations</h2></div><a href="?section=bookings">View all</a></div><?php require __DIR__ . '/partials/bookings-table.php'; ?></section>
    <?php elseif ($section === 'bookings'): ?>
      <section class="admin-card"><div class="card-heading"><div><span class="kicker">Reservations</span><h2>All Bookings</h2></div></div><?php require __DIR__ . '/partials/bookings-table.php'; ?></section>
    <?php elseif ($section === 'rooms'): ?>
      <form method="post" action="actions.php" id="bulk-room-status-form" hidden><?= csrf_input() ?><input type="hidden" name="action" value="bulk_room_status"><input type="hidden" name="maintenance_status" id="bulk-room-status"><div id="bulk-room-ids"></div></form>
      <section class="inventory-heading"><div><span class="kicker">Resort Operations · Live Matrix</span><h1>Cabana & Room Inventory</h1><p>Manage room tiers, nightly yields, housekeeping states, and pavilion facilities.</p></div><div class="inventory-actions"><button type="button" id="bulk-status-btn"><span class="material-symbols-outlined">rule</span>Toggle Availability</button><button type="button" id="open-room-drawer" class="inventory-primary"><span class="material-symbols-outlined">add</span>Add New Room</button></div></section>
      <section class="inventory-metrics"><article><small>Active Inventory</small><strong><?= $stats['rooms'] ?></strong><span>Pavilions Total</span></article><article><small>Ready for Check-in</small><strong><?= $stats['available'] ?></strong><span>Not currently occupied</span></article><article><small>Occupancy Rate</small><strong><?= $occupancyRate ?></strong><span><?= $stats['in_house_guests'] ?> guests in-house</span></article><article><small>Maintenance</small><strong><?= $stats['maintenance'] ?></strong><span><?= $stats['maintenance'] === 1 ? 'Cabana' : 'Cabanas' ?> under service</span></article></section>
      <section class="inventory-filters" id="inventory-filters"><span>Category</span><button type="button" class="active" data-filter="all">All (<?= $stats['rooms'] ?>)</button><button type="button" data-filter="Garden Cabana">Garden Cabana</button><button type="button" data-filter="Oceanfront Suite">Oceanfront Suite</button><button type="button" data-filter="Pool Villa">Pool Villa</button></section>
      <section class="admin-card"><div class="card-heading"><div><span class="kicker">Live Inventory</span><h2>Rooms & Cabanas</h2></div><div class="card-heading-actions"><a class="inventory-primary" href="../?page=rooms" target="_blank"><span class="material-symbols-outlined">visibility</span>View on Site</a><button type="button" class="inventory-primary" onclick="document.getElementById('open-room-drawer')?.click()"><span class="material-symbols-outlined">add</span>Add Cabana</button><span class="inquiry-count" id="inventory-count-badge"><?= count($rooms) ?> cabanas</span></div></div>
      <div class="room-admin-grid" id="room-admin-grid">
        <?php foreach ($rooms as $room): ?>
          <article class="room-admin-card" data-category="<?= htmlspecialchars($room['category']) ?>" data-status="<?= htmlspecialchars($room['maintenance_status']) ?>">
            <div class="room-card-media">
              <img src="<?= htmlspecialchars(admin_image_url($room['image'])) ?>" alt="<?= htmlspecialchars($room['name']) ?>">
              <span class="room-status-pill status-<?= htmlspecialchars($room['maintenance_status']) ?>">
                <i class="status-dot"></i><?= ucfirst(htmlspecialchars($room['maintenance_status'])) ?>
              </span>
              <?php if (!empty($room['featured'])): ?><span class="room-featured-pill">Featured</span><?php endif; ?>
            </div>
            <div class="room-card-content">
              <div class="room-card-meta">
                <span class="room-category-tag"><?= htmlspecialchars($room['category']) ?></span>
                <span class="room-capacity-tag"><span class="material-symbols-outlined">group</span><?= (int)$room['capacity'] ?> guests</span>
              </div>
              <h3><?= htmlspecialchars($room['name']) ?></h3>
              <div class="room-price-line">
                <strong><?= format_lkr((float)$room['price']) ?></strong><small>/ night</small>
                <?php if (!empty($room['size'])): ?><span class="room-size-spec">· <?= htmlspecialchars($room['size']) ?></span><?php endif; ?>
              </div>
              <div class="room-actions-bar">
                <button type="button" class="room-edit-toggle" aria-expanded="false" onclick="toggleRoomEdit(<?= (int)$room['id'] ?>)">
                  <span class="material-symbols-outlined">edit</span>Edit Room
                </button>
                <a class="room-view-site-btn" href="../?page=room&id=<?= (int)$room['id'] ?>" target="_blank" title="View Cabana on live website">
                  <span class="material-symbols-outlined">open_in_new</span>View on Site
                </a>
                <form method="post" action="actions.php" class="room-delete-inline" onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($room['name'])) ?>?');">
                  <?= csrf_input() ?>
                  <input type="hidden" name="action" value="delete_room">
                  <input type="hidden" name="id" value="<?= (int)$room['id'] ?>">
                  <button class="room-delete-btn" type="submit" title="Delete cabana">
                    <span class="material-symbols-outlined">delete</span>
                  </button>
                </form>
              </div>
              <div class="room-edit-panel" id="room-edit-panel-<?= (int)$room['id'] ?>" hidden>
                <form method="post" action="actions.php" class="room-edit-form">
                  <?= csrf_input() ?>
                  <input type="hidden" name="action" value="update_room">
                  <input type="hidden" name="id" value="<?= (int)$room['id'] ?>">
                  <div class="edit-form-heading">
                    <strong>Edit <?= htmlspecialchars($room['name']) ?></strong>
                    <button type="button" class="edit-close-btn" onclick="toggleRoomEdit(<?= (int)$room['id'] ?>)" aria-label="Close edit">
                      <span class="material-symbols-outlined">close</span>
                    </button>
                  </div>
                  <label>Cabana Name
                    <input name="name" value="<?= htmlspecialchars($room['name']) ?>" maxlength="191" required>
                  </label>
                  <div class="form-row-2">
                    <label>Category
                      <select name="category">
                        <option value="Garden Cabana" <?= $room['category']==='Garden Cabana'?'selected':'' ?>>Garden Cabana</option>
                        <option value="Oceanfront Suite" <?= $room['category']==='Oceanfront Suite'?'selected':'' ?>>Oceanfront Suite</option>
                        <option value="Pool Villa" <?= $room['category']==='Pool Villa'?'selected':'' ?>>Pool Villa</option>
                        <option value="Lagoon Suite" <?= $room['category']==='Lagoon Suite'?'selected':'' ?>>Lagoon Suite</option>
                        <option value="Treetop Loft" <?= $room['category']==='Treetop Loft'?'selected':'' ?>>Treetop Loft</option>
                      </select>
                    </label>
                    <label>Nightly Rate (LKR)
                      <input name="price" type="number" min="1" step="0.01" value="<?= htmlspecialchars($room['price']) ?>" required>
                    </label>
                  </div>
                  <div class="form-row-2">
                    <label>Guest Capacity
                      <input name="capacity" type="number" min="1" max="12" value="<?= (int)$room['capacity'] ?>">
                    </label>
                    <label>Availability
                      <select name="maintenance_status">
                        <option value="available" <?= $room['maintenance_status']==='available'?'selected':'' ?>>Available</option>
                        <option value="maintenance" <?= $room['maintenance_status']==='maintenance'?'selected':'' ?>>Maintenance</option>
                      </select>
                    </label>
                  </div>
                  <div class="edit-form-buttons">
                    <button type="button" class="btn-cancel" onclick="toggleRoomEdit(<?= (int)$room['id'] ?>)">Cancel</button>
                    <button class="inventory-primary btn-save" type="submit">
                      <span class="material-symbols-outlined">save</span>Save Changes
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div></section>
    <?php elseif ($section === 'inquiries'): ?>
      <section class="inventory-heading inquiry-heading"><div><span class="kicker">Concierge Desk · Guest Communication</span><h1>Guest Inquiries</h1><p>Review and respond to questions from guests before and during their stay.</p></div></section>
      <section class="inquiry-summary"><article><span class="material-symbols-outlined">mail</span><div><small>Total inquiries</small><strong><?= count($inquiries) ?></strong></div></article><article><span class="material-symbols-outlined">schedule</span><div><small>Awaiting response</small><strong><?= count($inquiries) ?></strong></div></article><article><span class="material-symbols-outlined">support_agent</span><div><small>Concierge status</small><strong>Online</strong></div></article></section>
      <section class="admin-card inquiry-card"><div class="card-heading"><div><span class="kicker">Concierge</span><h2>Guest Inquiries</h2></div><span class="inquiry-count"><?= count($inquiries) ?> <?= count($inquiries) === 1 ? 'message' : 'messages' ?></span></div><?php if($inquiries): ?><div class="inquiry-table-wrap"><table class="inquiry-table"><thead><tr><th>Full Name</th><th>Email Address</th><th>Subject</th><th>Message</th><th>Action</th></tr></thead><tbody><?php foreach($inquiries as $item): ?><tr><td><strong><?= htmlspecialchars($item['full_name']) ?></strong></td><td><a href="mailto:<?= htmlspecialchars($item['email']) ?>"><?= htmlspecialchars($item['email']) ?></a></td><td><?= htmlspecialchars($item['subject']) ?></td><td><?= htmlspecialchars($item['message']) ?></td><td><div class="inquiry-actions"><a class="inquiry-reply" target="_blank" rel="noopener" href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=<?= rawurlencode($item['email']) ?>&amp;su=<?= rawurlencode('Re: ' . $item['subject']) ?>&amp;body=<?= rawurlencode("Hello " . $item['full_name'] . ",\n\n\nOriginal message:\n" . $item['message']) ?>"><span class="material-symbols-outlined">reply</span>Reply</a><form method="post" action="actions.php" onsubmit="return confirm('Delete this guest inquiry?');"><?= csrf_input() ?><input type="hidden" name="action" value="delete_inquiry"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><button class="inquiry-delete" type="submit"><span class="material-symbols-outlined">delete</span>Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="inquiries-empty"><span class="material-symbols-outlined">mark_email_unread</span><strong>No guest inquiries yet</strong><p>Messages submitted through the Contact page will appear here.</p></div><?php endif; ?></section>
    <?php elseif ($section === 'newsletter'): ?>
      <section class="admin-card"><div class="card-heading"><div><span class="kicker">Audience</span><h2>Newsletter Subscribers</h2></div></div><div class="subscriber-list"><table><thead><tr><th>Email</th><th>Subscribed</th></tr></thead><tbody><?php foreach($subscribers as $item): ?><tr><td><?= htmlspecialchars($item['email']) ?></td><td><?= htmlspecialchars(substr($item['created_at'],0,16)) ?></td></tr><?php endforeach; ?></tbody></table><?php if(!$subscribers) echo '<p class="empty">No subscribers yet.</p>'; ?></div></section>
    <?php elseif ($section === 'payments'): ?>
      <?php $collected = 0.0; $pendingPayments = 0; foreach ($payments as $payment) { if ($payment['payment_status'] === 'paid') $collected += (float)$payment['amount']; if ($payment['payment_status'] === 'pending') $pendingPayments++; } ?>
      <section class="payment-kpis"><article><small>Revenue Collected</small><strong><?= format_lkr($collected) ?></strong></article><article><small>Pending Settlements</small><strong><?= $pendingPayments ?></strong></article><article><small>Payment Records</small><strong><?= count($payments) ?></strong></article><article><small>Refund Volume</small><strong><?= format_lkr(0) ?></strong></article></section>
      <section class="admin-card"><div class="card-heading"><div><span class="kicker">Financial Ledger</span><h2>Payment Transactions</h2></div></div><div class="inquiry-table-wrap"><table class="inquiry-table"><thead><tr><th>Booking</th><th>Guest</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th>Update</th></tr></thead><tbody><?php foreach ($payments as $payment): ?><tr><td>#<?= (int)$payment['booking_id'] ?> · <?= htmlspecialchars($payment['room_name']) ?></td><td><?= htmlspecialchars($payment['guest_name']) ?></td><td><?= format_lkr((float)$payment['amount']) ?></td><td><?= htmlspecialchars($payment['payment_method']) ?></td><td><?= htmlspecialchars($payment['payment_status']) ?></td><td><?= htmlspecialchars((string)$payment['created_at']) ?></td><td><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="update_payment_status"><input type="hidden" name="id" value="<?= (int)$payment['id'] ?>"><select name="payment_status"><option value="pending" <?= $payment['payment_status']==='pending'?'selected':'' ?>>Pending</option><option value="paid" <?= $payment['payment_status']==='paid'?'selected':'' ?>>Paid</option><option value="failed" <?= $payment['payment_status']==='failed'?'selected':'' ?>>Failed</option><option value="refunded" <?= $payment['payment_status']==='refunded'?'selected':'' ?>>Refunded</option></select><button type="submit">Save</button></form></td></tr><?php endforeach; if (!$payments): ?><tr><td colspan="7">No payment records yet.</td></tr><?php endif; ?></tbody></table></div></section>
    <?php elseif ($section === 'facilities'): ?>
      <section class="inventory-heading"><div><span class="kicker">Content &amp; Hospitality</span><h1>Facilities Management</h1><p>Add, update, and control facilities shown on the public website.</p></div></section>
      <section class="content-admin-grid"><form class="content-form" method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="add_facility"><label>Facility Name<input name="name" required></label><label>Material Icon<input name="icon" value="pool"></label><label>Description<textarea name="description" rows="3" required></textarea></label><button type="submit" class="inventory-primary">Add Facility</button></form><div class="admin-card content-list"><div class="card-heading"><div><span class="kicker">Public Amenities</span><h2>Facilities</h2></div></div><?php foreach($facilities as $item): ?><article><span class="material-symbols-outlined"><?= htmlspecialchars($item['icon']) ?></span><div><strong><?= htmlspecialchars($item['name']) ?></strong><p><?= htmlspecialchars($item['description']) ?></p></div><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="delete_facility"><input type="hidden" name="id" value="<?= $item['id'] ?>"><button class="text-danger" type="submit">Delete</button></form></article><?php endforeach; ?></div></section>
    <?php elseif ($section === 'gallery'): ?>
      <section class="inventory-heading"><div><span class="kicker">Content &amp; Hospitality</span><h1>Resort Gallery</h1><p>Manage photography and categories displayed in the public gallery.</p></div></section>
      <section class="content-admin-grid"><form class="content-form" method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="add_gallery"><label>Image Title<input name="title" required></label><label>Category<select name="category"><option>Hotel Exterior</option><option>Cabana Rooms</option><option>Swimming Pool</option><option>Restaurant</option><option>Garden</option><option>Nature</option></select></label><label>Image URL<input name="image" type="text" placeholder="assets/images/filename.jpg" required></label><button type="submit" class="inventory-primary">Add Gallery Image</button></form><div class="gallery-admin-grid"><?php foreach($galleryItems as $item): ?><article><img src="<?= htmlspecialchars(admin_image_url($item['image'])) ?>" alt=""><div><small><?= htmlspecialchars($item['category']) ?></small><strong><?= htmlspecialchars($item['title']) ?></strong><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="delete_gallery"><input type="hidden" name="id" value="<?= $item['id'] ?>"><button class="text-danger" type="submit">Delete</button></form></div></article><?php endforeach; ?></div></section>
    <?php elseif ($section === 'staff'): ?>
      <section class="inventory-heading"><div><span class="kicker">System · Access Control</span><h1>Staff Management</h1><p>Create staff accounts, manage roles, reset passwords, and control dashboard access.</p></div></section>
      <section class="content-admin-grid staff-admin-grid">
        <form class="content-form" method="post" action="actions.php">
          <?= csrf_input() ?><input type="hidden" name="action" value="add_staff">
          <label>Full Name<input name="full_name" maxlength="191" required></label>
          <label>Work Email<input name="email" type="email" maxlength="191" required></label>
          <label>Temporary Password<input name="password" type="password" minlength="8" maxlength="255" required></label>
          <label>Role<select name="role"><option value="staff">Staff</option><option value="manager">Manager</option><option value="concierge">Concierge</option></select></label>
          <button type="submit" class="inventory-primary">Create Staff Account</button>
        </form>
        <div class="admin-card staff-list"><div class="card-heading"><div><span class="kicker">Authorized Users</span><h2>Staff Accounts</h2></div><span class="inquiry-count"><?= count($staffMembers) ?> accounts</span></div>
          <?php if (!$staffMembers): ?><p class="empty">No staff accounts have been created.</p><?php else: ?>
            <?php foreach ($staffMembers as $member): ?>
              <article><div><span class="staff-avatar"><?= htmlspecialchars(strtoupper(substr($member['full_name'], 0, 1))) ?></span><div><strong><?= htmlspecialchars($member['full_name']) ?></strong><small><?= htmlspecialchars($member['email']) ?> · <?= htmlspecialchars($member['role']) ?></small></div></div><span class="staff-status <?= $member['is_active'] ? 'active' : 'inactive' ?>"><?= $member['is_active'] ? 'Active' : 'Inactive' ?></span><div class="staff-actions"><details><summary>Edit</summary><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="update_staff"><input type="hidden" name="id" value="<?= (int)$member['id'] ?>"><label>Name<input name="full_name" value="<?= htmlspecialchars($member['full_name']) ?>" maxlength="191" required></label><label>Email<input name="email" type="email" value="<?= htmlspecialchars($member['email']) ?>" maxlength="191" required></label><label>New Password<input name="password" type="password" minlength="8" maxlength="255" placeholder="Leave blank to keep current"></label><label>Role<select name="role"><option value="staff" <?= $member['role']==='staff'?'selected':'' ?>>Staff</option><option value="manager" <?= $member['role']==='manager'?'selected':'' ?>>Manager</option><option value="concierge" <?= $member['role']==='concierge'?'selected':'' ?>>Concierge</option></select></label><label>Status<select name="is_active"><option value="1" <?= $member['is_active']?'selected':'' ?>>Active</option><option value="0" <?= !$member['is_active']?'selected':'' ?>>Inactive</option></select></label><button type="submit" class="inventory-primary">Save Staff</button></form></details><form method="post" action="actions.php" onsubmit="return confirm('Remove this staff account?');"><?= csrf_input() ?><input type="hidden" name="action" value="delete_staff"><input type="hidden" name="id" value="<?= (int)$member['id'] ?>"><button type="submit" class="text-danger">Remove</button></form></div></article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>
    <?php elseif ($section === 'settings'): ?>
      <section class="inventory-heading"><div><span class="kicker">System · Account</span><h1>Settings</h1><p>Manage your administrator sign-in details and password.</p></div></section>
      <section class="admin-settings-grid">
        <section class="admin-card"><div class="card-heading"><div><span class="kicker">Account</span><h2>Login Details</h2></div></div><form class="room-edit-form admin-settings-form" method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="update_own_profile"><label>Username<input name="username" value="<?= htmlspecialchars($adminAccount['username']) ?>" maxlength="191" autocomplete="username" required></label><label>Email Address<input name="email" type="email" value="<?= htmlspecialchars((string)($adminAccount['email'] ?? '')) ?>" maxlength="191" autocomplete="email" required></label><button class="inventory-primary" type="submit">Save Login Details</button></form></section>
        <section class="admin-card"><div class="card-heading"><div><span class="kicker">Security</span><h2>Change Password</h2></div></div><form class="room-edit-form admin-settings-form" method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="change_own_password"><label>Current Password<input name="current_password" type="password" autocomplete="current-password" required></label><label>New Password<input name="new_password" type="password" minlength="8" maxlength="255" autocomplete="new-password" required></label><button class="inventory-primary" type="submit">Update Password</button></form></section>
      </section>
    <?php elseif ($section === 'notifications'): ?>
      <section class="inventory-heading notification-heading"><div><span class="kicker">Activity Center</span><h1>Notifications</h1><p>Recent bookings, guest inquiries, and system activity.</p></div><div class="notification-heading-actions"><span class="unread-summary"><?= $unreadNotifications ?> unread</span><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="mark_notifications_read"><input type="hidden" name="section" value="notifications"><button type="submit" class="inventory-primary mark-read-button" <?= $unreadNotifications === 0 ? 'disabled' : '' ?>><span class="material-symbols-outlined">done_all</span>Mark All as Read</button></form></div></section>
      <section class="admin-card notification-page"><div class="notification-list"><?php foreach($notifications as $notification): ?><a class="<?= !$notification['is_read']?'unread':'' ?>" href="<?= htmlspecialchars($notification['link']) ?>&read=<?= $notification['id'] ?>"><span class="notification-icon material-symbols-outlined"><?= $notification['type']==='booking'?'calendar_month':($notification['type']==='inquiry'?'mail':'notifications') ?></span><div><strong><?= htmlspecialchars($notification['title']) ?></strong><p><?= htmlspecialchars($notification['message']) ?></p><small><?= htmlspecialchars($notification['created_at']) ?></small></div><?php if(!$notification['is_read']): ?><i></i><?php endif; ?></a><?php endforeach; if(!$notifications): ?><p class="empty">No notifications yet.</p><?php endif; ?></div></section>
    <?php elseif ($section === 'reviews'): ?>
      <section class="inventory-heading"><div><span class="kicker">Content &amp; Hospitality</span><h1>Guest Reviews</h1><p>Moderate guest reviews shown on the public website.</p></div></section>
      <section class="admin-card"><div class="card-heading"><div><span class="kicker">Review Moderation</span><h2>Guest Reviews</h2></div></div><div class="data-list"><?php foreach($guestReviews as $review): ?><article><div><span class="avatar"><?= strtoupper(substr($review['guest_name'],0,1)) ?></span><div><strong><?= htmlspecialchars($review['guest_name']) ?></strong><small><?= htmlspecialchars($review['location']) ?> · <?= (int)$review['rating'] ?>/5</small></div></div><p><?= htmlspecialchars($review['review']) ?></p><form method="post" action="actions.php"><?= csrf_input() ?><input type="hidden" name="action" value="review_status"><input type="hidden" name="id" value="<?= $review['id'] ?>"><select name="status"><option <?= $review['status']==='Published'?'selected':'' ?>>Published</option><option <?= $review['status']==='Pending'?'selected':'' ?>>Pending</option><option <?= $review['status']==='Hidden'?'selected':'' ?>>Hidden</option></select><button class="text-danger" type="submit">Update</button></form></article><?php endforeach; if(!$guestReviews) echo '<p class="empty">No reviews yet.</p>'; ?></div></section>
    <?php endif; ?>
  </main>
  </div>
  <script>
    const adminSearch = document.getElementById('admin-search-input');
    const searchShortcut = document.querySelector('.admin-search kbd');
    if (/Mac|iPhone|iPad|iPod/i.test(navigator.platform) && searchShortcut) {
      searchShortcut.textContent = '⌘K';
    }
    const searchableItems = document.querySelectorAll([
      '.admin-main tbody tr',
      '.admin-main .room-admin-card',
      '.admin-main .content-list > article',
      '.admin-main .gallery-admin-grid > article',
      '.admin-main .data-list > article',
      '.admin-main .notification-page .notification-list > a',
      '.admin-main .staff-list > article'
    ].join(','));
    const updateInventoryCount = () => {
      const visibleRooms = Array.from(document.querySelectorAll('#room-admin-grid .room-admin-card'))
        .filter(card => card.style.display !== 'none' && !card.classList.contains('admin-search-hidden'));
      const badge = document.getElementById('inventory-count-badge');
      if (badge) badge.textContent = `${visibleRooms.length} ${visibleRooms.length === 1 ? 'cabana' : 'cabanas'}`;
    };
    adminSearch?.addEventListener('input', () => {
      const query = adminSearch.value.trim().toLocaleLowerCase();
      searchableItems.forEach(item => {
        item.classList.toggle('admin-search-hidden', query !== '' && !item.textContent.toLocaleLowerCase().includes(query));
      });
      updateInventoryCount();
    });
    document.addEventListener('keydown', event => {
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        adminSearch?.focus();
      }
    });

    document.getElementById('run-sheet-button')?.addEventListener('click', () => window.print());
    const notificationToggle = document.getElementById('notification-toggle');
    const notificationPopover = document.getElementById('notification-popover');
    notificationToggle?.addEventListener('click', (event) => {
      event.stopPropagation();
      const open = notificationPopover.classList.toggle('open');
      notificationToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', (event) => {
      if (!notificationPopover?.contains(event.target)) {
        notificationPopover?.classList.remove('open');
        notificationToggle?.setAttribute('aria-expanded','false');
      }
    });
    document.querySelectorAll('.staff-actions details').forEach((detail) => {
      detail.querySelector('summary')?.addEventListener('click', () => {
        const scrollY = window.scrollY;
        requestAnimationFrame(() => window.scrollTo(0, scrollY));
      });
      detail.addEventListener('toggle', () => {
        if (!detail.open) return;
        document.querySelectorAll('.staff-actions details').forEach((other) => {
          if (other !== detail) other.open = false;
        });
      });
    });
  </script>
  <?php if ($section === 'rooms'): ?>
  <div class="drawer-backdrop" id="room-drawer-backdrop"></div>
  <aside class="room-drawer" id="room-drawer" aria-hidden="true">
    <div class="drawer-header"><div><span class="kicker">Inventory</span><h2>Add New Cabana</h2></div><button type="button" id="close-room-drawer" aria-label="Close"><span class="material-symbols-outlined">close</span></button></div>
    <form class="room-form" method="post" action="actions.php" enctype="multipart/form-data">
      <?= csrf_input() ?>
      <input type="hidden" name="action" value="add_room">
      <label>Room Name<input name="name" required placeholder="Oceanfront Garden Cabana"></label>
      <label>Category<select name="category" required><option value="">Select category</option><option>Garden Cabana</option><option>Oceanfront Suite</option><option>Pool Villa</option><option>Lagoon Suite</option><option>Treetop Loft</option></select></label>
      <div class="drawer-grid"><label>Nightly Rate (LKR)<input name="price" type="number" min="1" required placeholder="480"></label><label>Guest Capacity<input name="capacity" type="number" min="1" max="12" required placeholder="2"></label></div>
      <div class="drawer-grid"><label>Room Size<input name="size" required placeholder="82 m²"></label><label>Featured<select name="featured"><option value="">Standard</option><option value="1">Featured</option></select></label></div>
      <label>Description<textarea name="description" rows="4" placeholder="Describe the cabana experience..."></textarea></label>
      <label>Upload Room Image<input name="room_image" type="file" accept="image/jpeg,image/png,image/webp"></label>
      <label>Or Image URL<input name="image" type="url" placeholder="https://..."></label>
      <div class="drawer-actions"><button type="button" id="cancel-room-drawer">Cancel</button><button type="submit" class="inventory-primary">Save Cabana</button></div>
    </form>
  </aside>
  <script>
    const drawer = document.getElementById('room-drawer');
    const backdrop = document.getElementById('room-drawer-backdrop');
    const openDrawer = () => { drawer.classList.add('open'); backdrop.classList.add('open'); drawer.setAttribute('aria-hidden','false'); };
    const closeDrawer = () => { drawer.classList.remove('open'); backdrop.classList.remove('open'); drawer.setAttribute('aria-hidden','true'); };
    document.getElementById('open-room-drawer')?.addEventListener('click', openDrawer);
    document.getElementById('close-room-drawer')?.addEventListener('click', closeDrawer);
    document.getElementById('cancel-room-drawer')?.addEventListener('click', closeDrawer);
    backdrop?.addEventListener('click', closeDrawer);

    function toggleRoomEdit(id) {
      const panel = document.getElementById('room-edit-panel-' + id);
      if (!panel) return;
      const isOpen = !panel.hidden;
      panel.hidden = isOpen;
      panel.closest('.room-admin-card')?.querySelector('.room-edit-toggle')?.setAttribute('aria-expanded', String(!isOpen));
      if (!isOpen) {
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        panel.querySelector('input[name="name"]')?.focus();
      }
    }

    const filterButtons = document.querySelectorAll('#inventory-filters button');
    const roomCards = document.querySelectorAll('#room-admin-grid .room-admin-card');
    const badge = document.getElementById('inventory-count-badge');
    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.dataset.filter;
        let visibleCount = 0;
        roomCards.forEach(card => {
          const match = filter === 'all' || card.dataset.category === filter;
          card.style.display = match ? '' : 'none';
          if (match && !card.classList.contains('admin-search-hidden')) visibleCount++;
        });
        if (badge) badge.textContent = `${visibleCount} ${visibleCount === 1 ? 'cabana' : 'cabanas'}`;
      });
    });

    document.getElementById('bulk-status-btn')?.addEventListener('click', () => {
      const cards = Array.from(document.querySelectorAll('#room-admin-grid .room-admin-card'));
      const visibleCards = cards.filter(card => card.style.display !== 'none' && !card.classList.contains('admin-search-hidden'));
      if (!visibleCards.length) return;
      const anyMaintenance = visibleCards.some(card => card.dataset.status === 'maintenance');
      const targetStatus = anyMaintenance ? 'available' : 'maintenance';
      if (confirm(`Do you want to switch all ${visibleCards.length} visible cabanas to "${targetStatus}" status?`)) {
        const idContainer = document.getElementById('bulk-room-ids');
        const bulkForm = document.getElementById('bulk-room-status-form');
        const statusInput = document.getElementById('bulk-room-status');
        if (!idContainer || !bulkForm || !statusInput) return;
        idContainer.replaceChildren(...visibleCards.map(card => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'room_ids[]';
          input.value = card.querySelector('.room-edit-form input[name="id"]')?.value ?? '';
          return input;
        }));
        statusInput.value = targetStatus;
        bulkForm.requestSubmit();
      }
    });
  </script>
  <?php endif; ?>
</body>
</html>

