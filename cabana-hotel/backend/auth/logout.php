<?php
require_once __DIR__ . '/../../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
verify_csrf();
unset($_SESSION['user_id'], $_SESSION['user_name']);
header('Location: ../../?page=account&logout=1');
exit;
