<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
$role = $_SESSION['role_name'];
?>
<main class="container dashboard">
  <div class="dashboard-heading"><div><span class="eyebrow">Προσωπικός χώρος</span><h1>Καλώς ήρθες, <?= e($_SESSION['username']) ?>!</h1><p class="muted">Έχεις συνδεθεί ως <strong><?= e($role) ?></strong>.</p></div><span class="role-pill"><?= e($role) ?></span></div>
  <div class="dashboard-grid">
    <section class="dashboard-main">
      <h2>Το περιβάλλον εργασίας σου</h2>
      <p>Από εδώ θα έχεις πρόσβαση στις υπηρεσίες που αντιστοιχούν στον ρόλο σου. Οι λειτουργίες καταλόγου, κρατήσεων και δανεισμών θα ενεργοποιηθούν στο επόμενο μέρος της εργασίας.</p>
      <?php if ($role === 'Μέλος'): ?>
        <div class="quick-links">
          <a class="quick-card" href="member/books.php"><span>📖</span><strong>Κατάλογος βιβλίων</strong><small>Προβολή διαθέσιμων τίτλων</small></a>
          <a class="quick-card" href="member/reservations.php"><span>🗓️</span><strong>Οι κρατήσεις μου</strong><small>Διαχείριση κρατήσεων</small></a>
          <a class="quick-card" href="member/loans.php"><span>📚</span><strong>Οι δανεισμοί μου</strong><small>Ιστορικό δανεισμών</small></a>
        </div>
      <?php else: ?>
        <div class="quick-links">
          <a class="quick-card" href="librarian/books.php"><span>📖</span><strong>Διαχείριση βιβλίων</strong><small>Κατάλογος και αντίτυπα</small></a>
          <a class="quick-card" href="librarian/reservations.php"><span>🗓️</span><strong>Κρατήσεις</strong><small>Επισκόπηση αιτημάτων</small></a>
          <a class="quick-card" href="librarian/loans.php"><span>📚</span><strong>Δανεισμοί</strong><small>Επισκόπηση δανεισμών</small></a>
          <a class="quick-card" href="librarian/users.php"><span>👥</span><strong>Χρήστες</strong><small>Διαχείριση μελών</small></a>
        </div>
      <?php endif; ?>
    </section>
    <aside class="dashboard-aside"><div class="aside-icon">✦</div><h3>Μικρή υπενθύμιση</h3><p>Η βιβλιοθήκη είναι ένας κοινός χώρος. Φρόντιζε τα βιβλία και σεβάσου τον χρόνο των υπόλοιπων αναγνωστών.</p></aside>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
