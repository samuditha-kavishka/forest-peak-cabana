<?php
require_once __DIR__.'/../config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
verify_csrf();
$name=trim($_POST['full_name']??'');$email=trim($_POST['email']??'');$subject=trim($_POST['subject']??'');$message=trim($_POST['message']??'');
if(!$name||mb_strlen($name)>191||!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($email)>191||!$subject||mb_strlen($subject)>191||!$message||mb_strlen($message)>5000){http_response_code(422);exit('Please complete all fields.');}
try {
    $pdo = db();
    $pdo->beginTransaction();
    $params = ['name'=>$name,'email'=>$email,'subject'=>$subject,'message'=>$message];
    $stmt = $pdo->prepare('INSERT INTO inquiries(full_name,email,subject,message) VALUES(:name,:email,:subject,:message)');
    $stmt->execute($params);
    $messageStmt = $pdo->prepare("INSERT INTO contact_messages(full_name,email,subject,message,status) VALUES(:name,:email,:subject,:message,'unread')");
    $messageStmt->execute($params);
    $notification = $pdo->prepare('INSERT INTO notifications(title,message,type,link) VALUES(:title,:message,:type,:link)');
    $notification->execute(['title'=>'New Guest Inquiry','message'=>$name.' sent an inquiry','type'=>'inquiry','link'=>'?section=inquiries']);
    $pdo->commit();
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Contact message creation failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Unable to send your message right now.');
}
header('Location: ../?page=contact&success=1');exit;
