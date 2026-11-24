<?php
require_once __DIR__ . '/../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
$checkin = trim((string)($_POST['checkin'] ?? ''));
$checkout = trim((string)($_POST['checkout'] ?? ''));
$roomId = filter_var($_POST['room_id'] ?? null, FILTER_VALIDATE_INT);
$guest = trim((string)($_POST['guest_name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$country = trim((string)($_POST['country'] ?? ''));
$adults = filter_var($_POST['adults'] ?? null, FILTER_VALIDATE_INT);
$children = filter_var($_POST['children'] ?? null, FILTER_VALIDATE_INT);
$requests = trim((string)($_POST['requests'] ?? ''));

verify_csrf();

$checkinDate = DateTimeImmutable::createFromFormat('!Y-m-d', $checkin);
$checkoutDate = DateTimeImmutable::createFromFormat('!Y-m-d', $checkout);
$dateErrors = DateTimeImmutable::getLastErrors();
$dateErrors = is_array($dateErrors) ? ($dateErrors['warning_count'] || $dateErrors['error_count']) : false;
$today = new DateTimeImmutable('today');
if ($dateErrors || !$checkinDate || !$checkoutDate || $checkinDate < $today || $checkoutDate <= $checkinDate) {
  http_response_code(422); exit('Please select a valid future stay with check-out after check-in.');
}
if (!$roomId || !$guest || mb_strlen($guest) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 191 ||
    !$phone || mb_strlen($phone) > 50 || !$country || mb_strlen($country) > 100 ||
    $adults === false || $adults < 1 || $adults > 12 || $children === false || $children < 0 || $children > 12 ||
    $adults + $children > 12 || mb_strlen($requests) > 5000) {
  http_response_code(422); exit('Please provide valid booking details.');
}
$pdo = db();
try {
  $pdo->beginTransaction();
  $stmt=$pdo->prepare('SELECT * FROM rooms WHERE id=:id FOR UPDATE');
  $stmt->execute(['id'=>$roomId]);
  $room=$stmt->fetch();
  if (!$room) {
    $pdo->rollBack();
    http_response_code(404);
    exit('Cabana not found.');
  }
  $nights = (int)$checkinDate->diff($checkoutDate)->days;
  if ($adults + $children > (int)$room['capacity']) {
    $pdo->rollBack();
    http_response_code(422);
    exit('The selected cabana cannot accommodate this guest count.');
  }
  $availability = $pdo->prepare("SELECT id FROM bookings WHERE room_id = :room_id AND status IN ('pending', 'confirmed', 'checked-in') AND checkin < :checkout AND checkout > :checkin LIMIT 1 FOR UPDATE");
  $availability->execute(['room_id'=>$roomId, 'checkout'=>$checkout, 'checkin'=>$checkin]);
  if ($availability->fetch()) {
    $pdo->rollBack();
    http_response_code(409);
    exit('The selected cabana is not available for those dates.');
  }
  $totals = calculate_booking_totals((float)$room['price'], $nights);
  $stmt=$pdo->prepare('INSERT INTO bookings(user_id,room_id,checkin,checkout,adults,children,guest_name,email,phone,country,requests,total,status) VALUES(:user_id,:room_id,:checkin,:checkout,:adults,:children,:guest_name,:email,:phone,:country,:requests,:total,:status)');
  $stmt->execute([
    'user_id'=>$_SESSION['user_id'] ?? null,
    'room_id'=>$roomId,'checkin'=>$checkin,'checkout'=>$checkout,'adults'=>$adults,'children'=>$children,
    'guest_name'=>$guest,'email'=>$email,'phone'=>$phone,'country'=>$country,'requests'=>$requests,
    'total'=>$totals['total'],'status'=>'confirmed'
  ]);
  $id=(int)$pdo->lastInsertId();
  $guestStmt = $pdo->prepare('INSERT INTO booking_guests(booking_id,full_name,email,phone,country) VALUES(:booking_id,:full_name,:email,:phone,:country)');
  $guestStmt->execute(['booking_id'=>$id,'full_name'=>$guest,'email'=>$email,'phone'=>$phone,'country'=>$country]);
  $paymentStmt = $pdo->prepare("INSERT INTO payments(booking_id,amount,payment_method,payment_status) VALUES(:booking_id,:amount,'pay_at_property','pending')");
  $paymentStmt->execute(['booking_id'=>$id,'amount'=>$totals['total']]);
  $notification=$pdo->prepare('INSERT INTO notifications(title,message,type,link) VALUES(:title,:message,:type,:link)');
  $notification->execute(['title'=>'New Reservation','message'=>$guest.' booked '.$room['name'],'type'=>'booking','link'=>'?section=bookings']);
  $pdo->commit();
} catch (Throwable $exception) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }
  error_log('Booking creation failed: ' . $exception->getMessage());
  http_response_code(500);
  exit('Unable to complete the reservation right now.');
}
$_SESSION['booking_success']=$id;
header('Location: ../?page=booking&success='.$id);
exit;
