<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Δημοτική Βιβλιοθήκη';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">Γνώση • Πολιτισμός • Κοινότητα</span>
    <h1>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h1>
    <p>Ένας ανοιχτός χώρος μάθησης και ανακάλυψης. Αναζητήστε το επόμενο αγαπημένο σας βιβλίο, ενημερωθείτε για τις δράσεις μας και γίνετε μέλος της βιβλιοθήκης.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="register.php">Γίνε μέλος</a>
      <a class="btn btn-outline" href="login.php">Σύνδεση</a>
    </div>
  </div>
  <div class="hero-art" role="img" aria-label="Εικονογράφηση βιβλίων">
    <div class="book-stack"><span></span><span></span><span></span><span></span></div>
    <div class="art-caption">Η γνώση είναι για όλους.</div>
  </div>
</section>
<section class="section-grid">
  <article class="info-card">
    <div class="card-icon">📚</div><h2>Η βιβλιοθήκη μας</h2>
    <p>Συγκεντρώνουμε έντυπο και ψηφιακό υλικό για όλες τις ηλικίες, με στόχο την καλλιέργεια της φιλαναγνωσίας και τη δια βίου μάθηση.</p>
  </article>
  <article class="info-card">
    <div class="card-icon">🕰️</div><h2>Ωράριο λειτουργίας</h2>
    <p>Δευτέρα–Παρασκευή: 09:00–20:00<br>Σάββατο: 09:00–14:00<br>Κυριακή: Κλειστά</p>
  </article>
  <article class="info-card">
    <div class="card-icon">🤝</div><h2>Γίνετε μέλος</h2>
    <p>Δημιουργήστε λογαριασμό για να αποκτήσετε πρόσβαση στις υπηρεσίες της βιβλιοθήκης και στο προσωπικό σας περιβάλλον.</p>
  </article>
</section>
<section class="location-section">
  <div><span class="eyebrow">Επισκεφθείτε μας</span><h2>Πού θα μας βρείτε</h2><p>Ο χάρτης δείχνει ενδεικτική τοποθεσία. Πριν από την τελική παρουσίαση, αντικαταστήστε τις συντεταγμένες με την πραγματική διεύθυνση της βιβλιοθήκης που θα επιλέξετε.</p><p><strong>Διεύθυνση:</strong> Κεντρική Πλατεία, Αθήνα</p></div>
  <div id="library-map" class="map" aria-label="Χάρτης τοποθεσίας βιβλιοθήκης"></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
