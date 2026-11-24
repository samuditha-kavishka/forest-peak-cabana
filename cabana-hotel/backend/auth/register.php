<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
verify_csrf();

$name = trim((string)($_POST['full_name'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');
$phone = trim((string)($_POST['phone'] ?? ''));

if (
    $name === '' || mb_strlen($name) > 191 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 191 ||
    strlen($password) < 8 || strlen($password) > 255 ||
    mb_strlen($phone) > 50
) {
    http_response_code(422);
    exit('Please provide valid registration details.');
}

try {
    $pdo = backend_database();
    $stmt = $pdo->prepare('INSERT INTO users(full_name,email,password_hash,phone) VALUES(:full_name,:email,:password_hash,:phone)');
    $stmt->execute([
        'full_name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'phone' => $phone ?: null,
    ]);
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$pdo->lastInsertId();
    $_SESSION['user_name'] = $name;
    header('Location: ../../?page=account&registered=1');
    exit;
} catch (PDOException $exception) {
    if ((int)$exception->errorInfo[1] === 1062) {
        http_response_code(409);
        exit('An account already exists for that email address.');
    }
    error_log('User registration failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Unable to create the account right now.');
}
