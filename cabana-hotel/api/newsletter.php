<?php
require_once __DIR__.'/../config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
verify_csrf();
$email=trim($_POST['email']??'');
if(!filter_var($email,FILTER_VALIDATE_EMAIL)){http_response_code(422);exit('Enter a valid email address.');}
$stmt=db()->prepare('INSERT INTO newsletter(email) VALUES(:email) ON DUPLICATE KEY UPDATE email = VALUES(email)');
$stmt->execute(['email'=>$email]);
header('Location: ../?page=home&newsletter=success');exit;
