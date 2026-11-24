<?php
require_once __DIR__ . '/../includes/admin_auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
verify_csrf();

$action = $_POST['action'] ?? '';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$redirect = 'index.php';
$staffActions = ['mark_notifications_read', 'booking_status', 'update_room', 'bulk_room_status'];
$selfServiceActions = ['update_own_profile', 'change_own_password'];
if (($_SESSION['admin_role'] ?? '') !== 'admin' && !in_array($action, array_merge($staffActions, $selfServiceActions), true)) {
    http_response_code(403);
    exit('This staff account is not authorized for that action.');
}

if ($action === 'mark_notifications_read') {
    db()->exec('UPDATE notifications SET is_read = 1');
    $section = trim((string)($_POST['section'] ?? 'notifications'));
    $allowedSections = ['overview','bookings','rooms','inquiries','newsletter','payments','facilities','gallery','reviews','notifications'];
    $redirect = 'index.php?section=' . (in_array($section, $allowedSections, true) ? $section : 'notifications');
    header('Location: ' . $redirect);
    exit;
}

if ($action === 'update_own_profile') {
    $username = trim((string)($_POST['username'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if ($username === '' || mb_strlen($username) > 191 || $email === '' || mb_strlen($email) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $redirect = 'index.php?section=settings&error=profile';
    } else {
        try {
            db()->prepare('UPDATE admins SET username = :username, email = :email WHERE id = :id AND is_active = 1')
                ->execute(['username' => $username, 'email' => $email, 'id' => (int)$_SESSION['admin_id']]);
            $_SESSION['admin_name'] = $username;
            $redirect = 'index.php?section=settings&saved=1';
        } catch (PDOException $exception) {
            $redirect = (int)($exception->errorInfo[1] ?? 0) === 1062
                ? 'index.php?section=settings&error=duplicate'
                : 'index.php?section=settings&error=save';
        }
    }
} elseif ($action === 'change_own_password') {
    $currentPassword = (string)($_POST['current_password'] ?? '');
    $newPassword = (string)($_POST['new_password'] ?? '');
    $passwordStmt = db()->prepare('SELECT password_hash FROM admins WHERE id = :id AND is_active = 1');
    $passwordStmt->execute(['id' => (int)$_SESSION['admin_id']]);
    $admin = $passwordStmt->fetch();
    if (!$admin || !password_verify($currentPassword, $admin['password_hash']) || strlen($newPassword) < 8 || strlen($newPassword) > 255) {
        $redirect = 'index.php?section=settings&error=password';
    } else {
        db()->prepare('UPDATE admins SET password_hash = :password_hash WHERE id = :id AND is_active = 1')
            ->execute(['password_hash' => password_hash($newPassword, PASSWORD_DEFAULT), 'id' => (int)$_SESSION['admin_id']]);
        session_regenerate_id(true);
        $redirect = 'index.php?section=settings&saved=1';
    }
} elseif ($action === 'add_room') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_INT);
    $capacity = filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT);
    $size = trim($_POST['size'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $featured = !empty($_POST['featured']) ? 1 : 0;
    $image = trim($_POST['image'] ?? '');

    if (!$name || !$category || $price === false || $capacity === false || !$size) {
        $redirect = 'index.php?section=rooms&error=invalid';
    } else {
        if (!empty($_FILES['room_image']['tmp_name']) && is_uploaded_file($_FILES['room_image']['tmp_name'])) {
            $uploadDir = __DIR__ . '/../assets/uploads';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $extension = strtolower(pathinfo($_FILES['room_image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg','jpeg','png','webp'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['room_image']['tmp_name']);
            $allowedMimeTypes = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
            if (in_array($extension, $allowedExtensions, true) && isset($allowedMimeTypes[$mime]) && $_FILES['room_image']['size'] <= 5 * 1024 * 1024) {
                $extension = $allowedMimeTypes[$mime];
                $filename = 'room-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
                if (move_uploaded_file($_FILES['room_image']['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $filename)) {
                    $image = 'assets/uploads/' . $filename;
                }
            }
        }
        if ($image && !preg_match('#^(https?://|assets/[A-Za-z0-9._/-]+)$#i', $image)) {
            $image = '';
        }
        if (!$image) $image = 'assets/images/08_room_interior_king_canopy_bed.jpg';
        $stmt = db()->prepare('INSERT INTO rooms (name,category,price,capacity,size,description,image,featured) VALUES (:name,:category,:price,:capacity,:size,:description,:image,:featured)');
        $stmt->execute(['name'=>$name,'category'=>$category,'price'=>$price,'capacity'=>$capacity,'size'=>$size,'description'=>$description,'image'=>$image,'featured'=>$featured]);
        $redirect = 'index.php?section=rooms&saved=1';
    }
} elseif ($action === 'booking_status' && $id) {
    $allowed = ['confirmed','checked-in','checked-out','cancelled'];
    $status = $_POST['status'] ?? '';
    if (in_array($status, $allowed, true)) {
        $stmt = db()->prepare('UPDATE bookings SET status = :status WHERE id = :id');
        $stmt->execute(['status'=>$status, 'id'=>$id]);
        $redirect = 'index.php?section=bookings&saved=1';
    }
} elseif ($action === 'add_staff') {
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'staff';
    if (!$name || mb_strlen($name) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 191 || strlen($password) < 8 || strlen($password) > 255 || !in_array($role, ['staff', 'manager', 'concierge'], true)) {
        $redirect = 'index.php?section=staff&error=invalid';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO staff(full_name,email,password_hash,role,is_active) VALUES(:full_name,:email,:password_hash,:role,1)');
            $stmt->execute(['full_name'=>$name, 'email'=>$email, 'password_hash'=>password_hash($password, PASSWORD_DEFAULT), 'role'=>$role]);
            $redirect = 'index.php?section=staff&saved=1';
        } catch (PDOException $exception) {
            $redirect = ((int)($exception->errorInfo[1] ?? 0) === 1062) ? 'index.php?section=staff&error=duplicate' : 'index.php?section=staff&error=save';
        }
    }
} elseif ($action === 'update_staff' && $id) {
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'staff';
    $isActive = filter_var($_POST['is_active'] ?? null, FILTER_VALIDATE_INT);
    if (!$name || mb_strlen($name) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 191 || ($password !== '' && (strlen($password) < 8 || strlen($password) > 255)) || !in_array($role, ['staff', 'manager', 'concierge'], true) || !in_array($isActive, [0, 1], true)) {
        $redirect = 'index.php?section=staff&error=invalid';
    } else {
        try {
            $sql = 'UPDATE staff SET full_name=:full_name,email=:email,role=:role,is_active=:is_active';
            $params = ['full_name'=>$name, 'email'=>$email, 'role'=>$role, 'is_active'=>$isActive, 'id'=>$id];
            if ($password !== '') {
                $sql .= ',password_hash=:password_hash';
                $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            }
            $sql .= ' WHERE id=:id';
            db()->prepare($sql)->execute($params);
            $redirect = 'index.php?section=staff&saved=1';
        } catch (PDOException $exception) {
            $redirect = ((int)($exception->errorInfo[1] ?? 0) === 1062) ? 'index.php?section=staff&error=duplicate' : 'index.php?section=staff&error=save';
        }
    }
} elseif ($action === 'delete_staff' && $id) {
    db()->prepare('DELETE FROM staff WHERE id=:id')->execute(['id'=>$id]);
    $redirect = 'index.php?section=staff&saved=1';
} elseif ($action === 'update_payment_status' && $id) {
    $paymentStatus = $_POST['payment_status'] ?? '';
    if (in_array($paymentStatus, ['pending', 'paid', 'failed', 'refunded'], true)) {
        $stmt = db()->prepare("UPDATE payments SET payment_status = :payment_status, payment_date = CASE WHEN :paid_status = 'paid' THEN COALESCE(payment_date, NOW()) ELSE payment_date END WHERE id = :id");
        $stmt->execute(['payment_status'=>$paymentStatus, 'paid_status'=>$paymentStatus, 'id'=>$id]);
    }
    $redirect = 'index.php?section=payments&saved=1';
} elseif ($action === 'update_room' && $id) {
    $name = trim((string)($_POST['name'] ?? ''));
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $maintenanceStatus = (string)($_POST['maintenance_status'] ?? '');
    $category = trim((string)($_POST['category'] ?? ''));
    $capacity = filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT);
    $size = trim((string)($_POST['size'] ?? ''));

    if (!$name || mb_strlen($name) > 191 || $price === false || $price <= 0 || !in_array($maintenanceStatus, ['available', 'maintenance'], true)) {
        $redirect = 'index.php?section=rooms&error=invalid';
    } else {
        $fields = ['name = :name', 'price = :price', 'maintenance_status = :maintenance_status'];
        $params = ['name' => $name, 'price' => $price, 'maintenance_status' => $maintenanceStatus, 'id' => $id];
        if ($category !== '') {
            $fields[] = 'category = :category';
            $params['category'] = $category;
        }
        if ($capacity !== false && $capacity !== null && $capacity > 0) {
            $fields[] = 'capacity = :capacity';
            $params['capacity'] = $capacity;
        }
        if ($size !== '') {
            $fields[] = 'size = :size';
            $params['size'] = $size;
        }
        $sql = 'UPDATE rooms SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $redirect = 'index.php?section=rooms&saved=1';
    }
} elseif ($action === 'bulk_room_status') {
    $maintenanceStatus = (string)($_POST['maintenance_status'] ?? '');
    $roomIds = $_POST['room_ids'] ?? null;
    if (!in_array($maintenanceStatus, ['available', 'maintenance'], true) || !is_array($roomIds) || !$roomIds) {
        $redirect = 'index.php?section=rooms&error=invalid';
    } else {
        $validatedIds = [];
        foreach ($roomIds as $roomId) {
            $validatedId = filter_var($roomId, FILTER_VALIDATE_INT);
            if ($validatedId === false || $validatedId < 1) {
                $validatedIds = [];
                break;
            }
            $validatedIds[] = (int)$validatedId;
        }
        $validatedIds = array_values(array_unique($validatedIds));
        if (!$validatedIds) {
            $redirect = 'index.php?section=rooms&error=invalid';
        } else {
            $placeholders = implode(',', array_fill(0, count($validatedIds), '?'));
            $existingRooms = db()->prepare("SELECT COUNT(*) FROM rooms WHERE id IN ($placeholders)");
            $existingRooms->execute($validatedIds);
            if ((int)$existingRooms->fetchColumn() !== count($validatedIds)) {
                $redirect = 'index.php?section=rooms&error=invalid';
            } else {
                $stmt = db()->prepare("UPDATE rooms SET maintenance_status = ? WHERE id IN ($placeholders)");
                $stmt->execute(array_merge([$maintenanceStatus], $validatedIds));
                $redirect = 'index.php?section=rooms&saved=1';
            }
        }
    }
} elseif ($action === 'add_facility') {
    $name=trim($_POST['name']??''); $icon=trim($_POST['icon']??'pool'); $description=trim($_POST['description']??'');
    if($name&&$description){$stmt=db()->prepare('INSERT INTO facilities(name,icon,description,status) VALUES(:name,:icon,:description,\'Active\')');$stmt->execute(['name'=>$name,'icon'=>$icon,'description'=>$description]);}
    $redirect='index.php?section=facilities&saved=1';
} elseif ($action === 'delete_facility' && $id) {
    $stmt=db()->prepare('DELETE FROM facilities WHERE id=:id');$stmt->execute(['id'=>$id]);$redirect='index.php?section=facilities&saved=1';
} elseif ($action === 'add_gallery') {
    $title=trim($_POST['title']??'');$category=trim($_POST['category']??'Hotel Exterior');$image=trim($_POST['image']??'');
    if($title&&$image&&preg_match('#^(https?://|assets/[A-Za-z0-9._/-]+)$#i', $image)){ $stmt=db()->prepare('INSERT INTO gallery(title,category,image) VALUES(:title,:category,:image)');$stmt->execute(['title'=>$title,'category'=>$category,'image'=>$image]); }
    $redirect='index.php?section=gallery&saved=1';
} elseif ($action === 'delete_gallery' && $id) {
    $stmt=db()->prepare('DELETE FROM gallery WHERE id=:id');$stmt->execute(['id'=>$id]);$redirect='index.php?section=gallery&saved=1';
} elseif ($action === 'delete_inquiry' && $id) {
    $stmt = db()->prepare('DELETE FROM inquiries WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $redirect = 'index.php?section=inquiries&saved=1';
} elseif ($action === 'review_status' && $id) {
    $status=$_POST['status']??'';$allowed=['Published','Pending','Hidden'];if(in_array($status,$allowed,true)){$stmt=db()->prepare('UPDATE reviews SET status=:status WHERE id=:id');$stmt->execute(['status'=>$status,'id'=>$id]);}
    $redirect='index.php?section=reviews&saved=1';
} elseif ($action === 'delete_room' && $id) {
    try {
        $stmt = db()->prepare('DELETE FROM rooms WHERE id = :id');
        $stmt->execute(['id'=>$id]);
        $redirect = 'index.php?section=rooms&saved=1';
    } catch (PDOException $e) {
        $redirect = 'index.php?section=rooms&error=room_in_use';
    }
}
header('Location: ' . $redirect);
exit;
