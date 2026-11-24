<?php
$roomId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
$stmt = db()->prepare('SELECT * FROM rooms WHERE id = :id');
$stmt->execute(['id'=>$roomId]);
$room = $stmt->fetch();
if (!$room) {
  echo '<section class="container not-found"><h1>Cabana not found</h1><p>The requested cabana could not be found.</p><a class="button button-primary" href="?page=rooms">View rooms</a></section>';
} else {
?>
<section class="container detail-page">
  <div>
    <span class="kicker"><?= htmlspecialchars($room['category']) ?></span><h1><?= htmlspecialchars($room['name']) ?></h1>
    <div class="detail-image"><img src="<?= htmlspecialchars($room['image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>"></div>
    <p class="detail-description"><?= htmlspecialchars($room['description']) ?></p>
  </div>
  <aside class="detail-summary"><small>From</small><strong><?= format_lkr((float)$room['price']) ?> <em>/ night</em></strong><div><span><b>Size</b><?= htmlspecialchars($room['size']) ?></span><span><b>Guests</b><?= $room['capacity'] ?> guests</span></div><a class="button button-primary" href="?page=booking&room=<?= $room['id'] ?>">Reserve Cabana</a></aside>
</section>
<?php } ?>
