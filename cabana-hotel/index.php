<?php
require_once __DIR__ . '/config.php';
$page = $_GET['page'] ?? 'home';
$allowed = ['home', 'about', 'rooms', 'room', 'facilities', 'gallery', 'restaurant', 'reviews', 'contact', 'booking', 'account'];
if (!in_array($page, $allowed, true)) $page = '404';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#032517">
  <title><?= htmlspecialchars($siteName) ?> — <?= ucfirst($page) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=facilities-row-3">
</head>
<body>
  <?php require __DIR__ . '/partials/header.php'; ?>
  <main>
    <?php require __DIR__ . "/pages/$page.php"; ?>
  </main>
  <?php require __DIR__ . '/partials/footer.php'; ?>
  <script src="assets/js/app.js"></script>
</body>
</html>
