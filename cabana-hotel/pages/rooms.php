<?php
$category = trim((string)($_GET['category'] ?? ''));
$stmt = db()->prepare('SELECT * FROM rooms WHERE (:category_filter = "" OR category = :category_value) ORDER BY featured DESC, price ASC');
$stmt->execute(['category_filter'=>$category, 'category_value'=>$category]);
$rooms = $stmt->fetchAll();
?>
<section class="container page-intro">
  <div><span class="kicker">Accommodations</span><h1>Cabanas & Suites</h1><p>Thoughtfully proportioned sanctuaries crafted from warm timber, natural stone, and open-air pavilions.</p></div>
  <div class="best-rate"><span class="material-symbols-outlined">eco</span><div><strong>Best Rate Guarantee</strong><small>Complimentary breakfast included</small></div></div>
</section>
<section class="container filter-bar"><div id="room-filters" class="pills"><button class="<?= $category === '' ? 'active' : '' ?>" data-category="">All Rooms</button><button class="<?= $category === 'Garden Cabana' ? 'active' : '' ?>" data-category="Garden Cabana">Garden Cabana</button><button class="<?= $category === 'Oceanfront Suite' ? 'active' : '' ?>" data-category="Oceanfront Suite">Oceanfront Suite</button><button class="<?= $category === 'Pool Villa' ? 'active' : '' ?>" data-category="Pool Villa">Pool Villa</button></div></section>
<section class="container section room-list">
  <div class="room-grid">
    <?php foreach ($rooms as $room): ?>
      <article class="room-card">
        <div class="card-image"><img src="<?= htmlspecialchars($room['image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>"><span><?= htmlspecialchars($room['capacity']) ?> Guests</span></div>
        <div class="card-body"><h3><?= htmlspecialchars($room['name']) ?></h3><p><?= htmlspecialchars($room['description']) ?></p><div class="amenities"><span>Wi-Fi</span><span>A/C</span><span><?= htmlspecialchars($room['size']) ?></span></div><div class="card-bottom"><div><strong><?= format_lkr((float)$room['price']) ?> <em>/ night</em></strong></div><a class="button button-secondary" href="?page=room&id=<?= $room['id'] ?>">View Details</a></div></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
