<?php
$roomId = filter_var($_GET['room'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$rooms = db()->query('SELECT * FROM rooms ORDER BY price')->fetchAll();
$selected = null;
foreach ($rooms as $r) if ((int)$r['id'] === (int)$roomId) $selected = $r;
$selected ??= $rooms[0];
?>
<section class="container booking-page">
  <?php if(isset($_GET['success'])): ?><div class="booking-success"><strong>Reservation confirmed.</strong><span>Thank you. Your booking reference is CAB-<?= str_pad((string)(int)$_GET['success'],5,'0',STR_PAD_LEFT) ?>.</span></div><?php endif; ?>
  <div class="booking-main">
    <div class="booking-heading"><span class="kicker">01 / Private Reservation</span><h1>Reserve Your Sanctuary</h1></div>
    <form id="booking-form" class="booking-form" action="api/booking.php" method="post">
      <?= csrf_input() ?>
      <input type="hidden" name="room_id" id="room-id" value="<?= $selected['id'] ?>">
      <div class="form-card"><h2><span>1</span>Stay Dates & Guests</h2><div class="form-grid"><label>Check-in Date<input name="checkin" id="checkin" type="date" required></label><label>Check-out Date<input name="checkout" id="checkout" type="date" required></label></div><div class="form-grid guest-count"><label>Adults<select name="adults" id="adults"><option>1</option><option selected>2</option><option>3</option><option>4</option></select></label><label>Children<select name="children"><option selected>0</option><option>1</option><option>2</option><option>3</option></select></label></div></div>
      <div class="form-card"><h2><span>2</span>Select Your Cabana</h2><div class="cabana-list"><?php foreach ($rooms as $r): ?><label class="cabana-option <?= $r['id']===$selected['id']?'selected':'' ?>"><input type="radio" name="cabana_choice" value="<?= $r['id'] ?>" data-rate="<?= $r['price'] ?>" <?= $r['id']===$selected['id']?'checked':'' ?>><img src="<?= htmlspecialchars($r['image']) ?>" alt=""><div><strong><?= htmlspecialchars($r['name']) ?></strong><small><?= htmlspecialchars($r['description']) ?></small></div><b><?= format_lkr((float)$r['price']) ?> / night</b></label><?php endforeach; ?></div></div>
      <div class="form-card"><h2><span>3</span>Guest Information</h2><div class="form-grid"><label>Full Name<input name="guest_name" required></label><label>Email Address<input name="email" type="email" required></label><label>Phone Number<input name="phone" type="tel" required></label><label>Country<input name="country" required></label></div><label>Special Requests<textarea name="requests" rows="3"></textarea></label></div>
      <button class="button button-primary booking-mobile-submit" type="submit">Confirm Booking</button>
    </form>
  </div>
  <aside class="booking-summary"><img src="<?= htmlspecialchars($selected['image']) ?>" alt=""><div class="summary-body"><small>Selected Cabana</small><h3 id="summary-room"><?= htmlspecialchars($selected['name']) ?></h3><div class="summary-lines"><p><span>Room subtotal</span><b id="subtotal">LKR 0.00</b></p><p><span>Resort & sanctuary fee</span><b id="fee">LKR 140.00</b></p><p><span>Taxes (12%)</span><b id="taxes">LKR 0.00</b></p></div><div class="total"><span>Total</span><strong id="total">LKR 0.00</strong></div><button class="button button-primary" type="submit" form="booking-form">Confirm Booking</button></div></aside>
</section>
