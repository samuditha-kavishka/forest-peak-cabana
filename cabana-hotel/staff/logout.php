<?php
require_once __DIR__ . '/../includes/staff_auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
verify_csrf();
staff_logout();
header('Location: login.php');
exit;
