<?php
require_once __DIR__ . '/../includes/admin_auth.php';

if (isset($_POST['logout'])) {
    verify_csrf();
    admin_logout();
    header('Location: login.php');
    exit;
}
