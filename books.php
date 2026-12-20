<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('Μέλος');
$pageTitle = 'Κατάλογος βιβλίων';
require_once __DIR__ . '/../../includes/header.php';
?>
<main class="container placeholder-page"><span class="eyebrow">Μέλος</span><h1>Κατάλογος βιβλίων</h1><div class="info-card"><h2>Σελίδα υπό κατασκευή</h2><p>Η συγκεκριμένη λειτουργία αποτελεί placeholder του Α΄ Μέρους. Η πλήρης υλοποίησή της προβλέπεται στο Β΄ Μέρος της εργασίας.</p><a class="btn btn-primary" href="<?= e(BASE_URL) ?>/dashboard/index.php">Επιστροφή στο dashboard</a></div></main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
