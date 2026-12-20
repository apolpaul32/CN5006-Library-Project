<?php $pageTitle = $pageTitle ?? 'Δημοτική Βιβλιοθήκη'; ?>
<!doctype html>
<html lang="el">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Δημοτική Βιβλιοθήκη - υπηρεσίες ανάγνωσης και δανεισμού">
  <title><?= e($pageTitle) ?> | Δημοτική Βιβλιοθήκη</title>
  <link rel="preconnect" href="https://unpkg.com">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/style.css">
  <?php if (basename($_SERVER['PHP_SELF']) === 'index.php' && !str_contains($_SERVER['PHP_SELF'], '/dashboard/')): ?>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <?php endif; ?>
</head>
<body>
<header class="site-header"><div class="nav-container">
  <a class="brand" href="<?= e(BASE_URL) ?>/index.php"><span class="brand-mark">Β</span><span>Δημοτική <strong>Βιβλιοθήκη</strong></span></a>
  <button class="nav-toggle" id="nav-toggle" aria-label="Άνοιγμα μενού" aria-expanded="false">☰</button>
  <nav class="main-nav" id="main-nav">
    <a href="<?= e(BASE_URL) ?>/index.php">Αρχική</a>
    <?php if (is_logged_in()): ?>
      <a href="<?= e(BASE_URL) ?>/dashboard/index.php">Dashboard</a>
      <a class="nav-cta" href="<?= e(BASE_URL) ?>/logout.php">Αποσύνδεση</a>
    <?php else: ?>
      <a href="<?= e(BASE_URL) ?>/login.php">Σύνδεση</a>
      <a class="nav-cta" href="<?= e(BASE_URL) ?>/register.php">Εγγραφή</a>
    <?php endif; ?>
  </nav>
</div></header>
