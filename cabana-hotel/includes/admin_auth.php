<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('cabana_admin_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/'
    ]);
    session_start();
}

require_once __DIR__ . '/../config.php';

function admin_authenticated(): bool {
    return ($_SESSION['admin_authenticated'] ?? false) === true
        && filter_var($_SESSION['admin_id'] ?? null, FILTER_VALIDATE_INT) !== false;
}

function require_admin(): void {
    if (!admin_authenticated()) {
        header('Location: login.php');
        exit;
    }
}

function admin_login(string $email, string $password): bool {
    $now = time();
    if (!empty($_SESSION['admin_login_lock_until']) && $now < (int)$_SESSION['admin_login_lock_until']) {
        return false;
    }
    if (!empty($_SESSION['admin_login_lock_until']) && $now >= (int)$_SESSION['admin_login_lock_until']) {
        unset($_SESSION['admin_login_attempts'], $_SESSION['admin_login_lock_until']);
    }
    $stmt = db()->prepare(
        'SELECT id, username, email, password_hash, role
         FROM admins
         WHERE is_active = 1 AND (LOWER(email) = LOWER(:email) OR username = :username)
         LIMIT 1'
    );
    $stmt->execute(['email' => $email, 'username' => $email]);
    $admin = $stmt->fetch();
    if (!$admin || !password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_login_attempts'] = (int)($_SESSION['admin_login_attempts'] ?? 0) + 1;
        if ($_SESSION['admin_login_attempts'] >= 5) {
            $_SESSION['admin_login_lock_until'] = $now + 300;
        }
        return false;
    }

    session_regenerate_id(true);
    unset($_SESSION['admin_login_attempts'], $_SESSION['admin_login_lock_until']);
    setcookie('cabana_staff_session', '', [
        'expires' => time() - 42000,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    $_SESSION['admin_id'] = (int)$admin['id'];
    $_SESSION['admin_name'] = $admin['username'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['admin_authenticated'] = true;
    return true;
}

function admin_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], '', $params['secure'], $params['httponly']);
    }
    session_destroy();
}
