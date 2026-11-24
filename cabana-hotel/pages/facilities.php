<section class="container content-hero"><span class="kicker">Spaces for Well-being</span><h1>Curated Amenities</h1><p>Every detail supports restorative days and unhurried evenings.</p><div class="content-hero-image"><img src="assets/images/19_oceanfront_infinity_pool.jpg" alt="Oceanfront infinity pool"></div></section>
<?php
$facilityImages = [
    'Free Wi-Fi' => 'assets/images/08_room_interior_king_canopy_bed.jpg',
    'Free Parking' => 'assets/images/25_limestone_colonnade_hotel_exterior.jpg',
    'Room Service' => 'assets/images/17_artisanal_resort_breakfast_tray.jpg',
    'Air Conditioning' => 'assets/images/09_tropical_outdoor_stone_bathroom.jpg'
];
?>
<section class="container facility-grid"><?php foreach(db()->query("SELECT * FROM facilities WHERE status='Active' ORDER BY id")->fetchAll() as $facility): ?><article><?php if (isset($facilityImages[$facility['name']])): ?><img src="<?= htmlspecialchars($facilityImages[$facility['name']]) ?>" alt="<?= htmlspecialchars($facility['name']) ?>"><?php endif; ?><span class="material-symbols-outlined"><?= htmlspecialchars($facility['icon']) ?></span><h2><?= htmlspecialchars($facility['name']) ?></h2><p><?= htmlspecialchars($facility['description']) ?></p></article><?php endforeach; ?></section>
