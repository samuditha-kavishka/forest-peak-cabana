<?php
$rooms = db()->query('SELECT * FROM rooms WHERE featured = 1 ORDER BY id')->fetchAll();
?>
<section class="hero">
  <div class="hero-slideshow" aria-hidden="true">
    <span style="background-image:url('assets/images/01_hero_cabana_lagoon_resort.jpg')"></span>
    <span style="background-image:url('assets/images/04_sunset_ocean_lounge_deck.jpg')"></span>
    <span style="background-image:url('assets/images/19_oceanfront_infinity_pool.jpg')"></span>
    <span style="background-image:url('assets/images/21_sunset_secluded_tropical_cove.jpg')"></span>
  </div>
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <div class="eyebrow"><span></span> Coral Palm Cove · Tropical Bay</div>
    <h1>Sanctuary in the Tropics</h1>
    <p>An intimate collection of fourteen private architectural cabanas nestled between lush coastal jungle and calm turquoise waters.</p>
  </div>
</section>
<section class="container booking-search-wrap">
  <form class="booking-search" action="?page=rooms" method="get">
    <input type="hidden" name="page" value="rooms">
    <label>Check-In<input name="checkin" type="date"></label>
    <label>Check-Out<input name="checkout" type="date"></label>
    <label>Guests<select name="guests"><option>1 Guest</option><option selected>2 Guests</option><option>3 Guests</option><option>4 Guests</option></select></label>
    <label>Room Type<select name="category"><option value="">All Cabanas</option><option>Garden Cabana</option><option>Oceanfront Suite</option><option>Pool Villa</option></select></label>
    <button class="button button-primary" type="submit">Check Availability <span class="material-symbols-outlined">arrow_forward</span></button>
  </form>
</section>
<section class="container section">
  <div class="section-heading">
    <div><span class="kicker">01 / Accommodations</span><h2>Featured Cabanas & Suites</h2></div>
    <a class="text-link" href="?page=rooms">Explore All Cabanas <span class="material-symbols-outlined">arrow_forward</span></a>
  </div>
  <div class="room-grid">
    <?php foreach ($rooms as $room): ?>
      <article class="room-card">
        <div class="card-image"><img src="<?= htmlspecialchars($room['image']) ?>" alt="<?= htmlspecialchars($room['name']) ?>"><span><?= htmlspecialchars($room['category']) ?></span></div>
        <div class="card-body"><h3><?= htmlspecialchars($room['name']) ?></h3><p><?= htmlspecialchars($room['description']) ?></p>        <div class="card-bottom"><div><small>From</small><strong><?= format_lkr((float)$room['price']) ?> <em>/ night</em></strong></div><a class="button button-secondary" href="?page=room&id=<?= $room['id'] ?>">View Details</a></div></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<section class="philosophy">
  <div class="container split">
    <img src="assets/images/02_open_air_timber_colonnade_architecture.jpg" alt="Open-air tropical hotel pavilion">
    <div><span class="kicker">02 / Our Philosophy</span><h2>Architecture in Harmony with Coastal Nature</h2><p>Cabana Hotel is a quiet retreat from the pace of modern travel. Every space blends natural textures, filtered light, and the rhythm of the coast.</p><a class="button button-primary" href="?page=about">Our Story</a></div>
  </div>
</section>
