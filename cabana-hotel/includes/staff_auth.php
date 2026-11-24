<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('cabana_staff_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/'
    ]);
    session_start();
}

require_once __DIR__ . '/../config.php';

function staff_authenticated(): bool {
    return ($_SESSION['staff_authenticated'] ?? false) === true
        && filter_var($_SESSION['staff_id'] ?? null, FILTER_VALIDATE_INT) !== false;
}

function require_staff(): void {
    if (!staff_authenticated()) {
        header('Location: login.php');
        exit;
    }
}

function staff_login(string $identifier, string $password): bool {
    $now = time();
    if (!empty($_SESSION['staff_login_lock_until']) && $now < (int)$_SESSION['staff_login_lock_until']) {
        return false;
    }
    if (!empty($_SESSION['staff_login_lock_until']) && $now >= (int)$_SESSION['staff_login_lock_until']) {
        unset($_SESSION['staff_login_attempts'], $_SESSION['staff_login_lock_until']);
    }
    $stmt = db()->prepare(
        'SELECT id, full_name, email, password_hash, role
         FROM staff
         WHERE is_active = 1 AND (LOWER(email) = LOWER(:email) OR CAST(id AS CHAR) = :staff_id)
         LIMIT 1'
    );
    $stmt->execute(['email' => $identifier, 'staff_id' => $identifier]);
    $staff = $stmt->fetch();
    if (!$staff || !password_verify($password, $staff['password_hash'])) {
        $_SESSION['staff_login_attempts'] = (int)($_SESSION['staff_login_attempts'] ?? 0) + 1;
        if ($_SESSION['staff_login_attempts'] >= 5) {
            $_SESSION['staff_login_lock_until'] = $now + 300;
        }
        return false;
    }

    session_regenerate_id(true);
    unset($_SESSION['staff_login_attempts'], $_SESSION['staff_login_lock_until']);
    setcookie('cabana_admin_session', '', [
        'expires' => time() - 42000,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    $_SESSION['staff_id'] = (int)$staff['id'];
    $_SESSION['staff_name'] = $staff['full_name'];
    $_SESSION['staff_role'] = $staff['role'];
    $_SESSION['staff_authenticated'] = true;
    return true;
}

function staff_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], '', $params['secure'], $params['httponly']);
    }
    session_destroy();
}
