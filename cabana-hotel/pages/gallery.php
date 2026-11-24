<?php
$images = db()->query('SELECT * FROM gallery ORDER BY id')->fetchAll();
$categories = [];
foreach ($images as $image) {
    if (!in_array($image['category'], $categories, true)) {
        $categories[] = $image['category'];
    }
}
?>
<section class="container gallery-reference-intro">
  <div class="gallery-reference-heading">
    <div class="gallery-reference-kicker"><span>05 / Curated Photography</span><i></i></div>
    <h1>Visual Sanctuary</h1>
    <p>Step inside our sunlit pavilions, tranquil lagoon pools, and lush coastal gardens through a curated lens of unhurried tropical luxury.</p>
  </div>
  <div class="gallery-reference-count">
    <span class="material-symbols-outlined">photo_library</span>
    <div><strong id="photo-count"><?= count($images) ?> <?= count($images) === 1 ? 'Moment' : 'Moments' ?></strong><small>Click any frame to expand</small></div>
  </div>
  <div class="gallery-filters" id="gallery-filters">
    <button class="gallery-filter active" type="button" data-filter="all">All</button>
    <?php foreach ($categories as $category): ?>
      <button class="gallery-filter" type="button" data-filter="<?= htmlspecialchars($category) ?>"><?= htmlspecialchars($category === 'Nature' ? 'Nature & Surroundings' : $category) ?></button>
    <?php endforeach; ?>
  </div>
</section>

<section class="container gallery-reference-grid" id="gallery-grid" aria-label="Gallery">
  <?php foreach ($images as $index => $image): ?>
    <article class="gallery-reference-card" data-category="<?= htmlspecialchars($image['category']) ?>" data-title="<?= htmlspecialchars($image['title']) ?>">
      <div class="gallery-reference-image">
        <img src="<?= htmlspecialchars($image['image']) ?>" alt="<?= htmlspecialchars($image['title']) ?>" loading="<?= $index < 2 ? 'eager' : 'lazy' ?>">
      </div>
      <div class="gallery-reference-overlay">
        <span class="gallery-expand material-symbols-outlined">open_in_full</span>
        <div><small><?= htmlspecialchars($image['category'] === 'Nature' ? 'Nature & Surroundings' : $image['category']) ?></small><h2><?= htmlspecialchars($image['title']) ?></h2></div>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<div class="gallery-lightbox" id="gallery-lightbox" role="dialog" aria-modal="true" aria-label="Image preview" aria-hidden="true">
  <button class="gallery-lightbox-close" id="gallery-lightbox-close" type="button" aria-label="Close preview"><span class="material-symbols-outlined">close</span></button>
  <button class="gallery-lightbox-prev" id="gallery-lightbox-prev" type="button" aria-label="Previous image"><span class="material-symbols-outlined">chevron_left</span></button>
  <button class="gallery-lightbox-next" id="gallery-lightbox-next" type="button" aria-label="Next image"><span class="material-symbols-outlined">chevron_right</span></button>
  <div class="gallery-lightbox-content">
    <img id="gallery-lightbox-image" src="" alt="">
    <div><span id="gallery-lightbox-category"></span><h2 id="gallery-lightbox-title"></h2><small id="gallery-lightbox-counter"></small></div>
  </div>
</div>
