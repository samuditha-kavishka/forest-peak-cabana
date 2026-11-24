<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="?page=home" aria-label="Forest Peak Cabana home">
      <span class="brand-mark material-symbols-outlined">spa</span>
      <span><?= htmlspecialchars($siteName) ?></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-label="Open menu">
      <span class="material-symbols-outlined">menu</span>
    </button>
    <nav class="main-nav" aria-label="Main navigation">
      <?php
      $nav = ['home'=>'Home','about'=>'About','rooms'=>'Rooms','facilities'=>'Facilities','gallery'=>'Gallery','contact'=>'Contact'];
      foreach ($nav as $key => $label): ?>
        <a class="<?= $page === $key ? 'active' : '' ?>" href="?page=<?= $key ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-actions">
      <a class="button button-primary" href="?page=booking">Book Now</a>
      <a class="profile-button" href="admin/index.php" aria-label="Admin dashboard">
        <span class="material-symbols-outlined">person</span>
      </a>
    </div>
  </div>
</header>
