<?php
require_once __DIR__ . '/../includes/staff_auth.php';
require_staff();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
verify_csrf();
$action = (string)($_POST['action'] ?? '');
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$redirect = 'dashboard.php';

if ($action === 'booking_status' && $id) {
    $status = (string)($_POST['status'] ?? '');
    if (!in_array($status, ['checked-in', 'checked-out'], true)) {
        http_response_code(422);
        exit('Invalid booking status.');
    }
    $stmt = db()->prepare("UPDATE bookings SET status = :status WHERE id = :id AND status IN ('pending','confirmed','checked-in')");
    $stmt->execute(['status' => $status, 'id' => $id]);
} elseif ($action === 'room_status' && $id) {
    $status = (string)($_POST['maintenance_status'] ?? '');
    if (!in_array($status, ['available', 'maintenance'], true)) {
        http_response_code(422);
        exit('Invalid room status.');
    }
    db()->prepare('UPDATE rooms SET maintenance_status = :status WHERE id = :id')->execute(['status' => $status, 'id' => $id]);
} elseif ($action === 'service_status' && $id) {
    $status = (string)($_POST['status'] ?? '');
    if (!in_array($status, ['pending', 'in-progress', 'completed'], true)) {
        http_response_code(422);
        exit('Invalid service status.');
    }
    db()->prepare('UPDATE guest_service_requests SET status = :status WHERE id = :id')->execute(['status' => $status, 'id' => $id]);
} elseif ($action === 'update_profile') {
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if ($name === '' || mb_strlen($name) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: dashboard.php?error=profile');
        exit;
    }
    try {
        db()->prepare('UPDATE staff SET full_name = :name, email = :email WHERE id = :id')->execute(['name' => $name, 'email' => $email, 'id' => (int)$_SESSION['staff_id']]);
        $_SESSION['staff_name'] = $name;
    } catch (PDOException $exception) {
        header('Location: dashboard.php?error=profile');
        exit;
    }
} elseif ($action === 'change_password') {
    $current = (string)($_POST['current_password'] ?? '');
    $new = (string)($_POST['new_password'] ?? '');
    $stmt = db()->prepare('SELECT password_hash FROM staff WHERE id = :id AND is_active = 1');
    $stmt->execute(['id' => (int)$_SESSION['staff_id']]);
    $staff = $stmt->fetch();
    if (!$staff || !password_verify($current, $staff['password_hash']) || strlen($new) < 8 || strlen($new) > 255) {
        header('Location: dashboard.php?error=password');
        exit;
    }
    db()->prepare('UPDATE staff SET password_hash = :password_hash WHERE id = :id')->execute(['password_hash' => password_hash($new, PASSWORD_DEFAULT), 'id' => (int)$_SESSION['staff_id']]);
} else {
    http_response_code(422);
    exit('Unsupported staff action.');
}

header('Location: ' . $redirect . '?saved=1');
exit;
