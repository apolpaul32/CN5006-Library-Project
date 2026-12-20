<footer class="site-footer"><div class="footer-inner"><span>© <?= date('Y') ?> Δημοτική Βιβλιοθήκη</span><span>Η γνώση ενώνει την κοινότητα.</span></div></footer>
<script src="<?= e(BASE_URL) ?>/assets/js/app.js"></script>
<?php if (basename($_SERVER['PHP_SELF']) === 'index.php' && !str_contains($_SERVER['PHP_SELF'], '/dashboard/')): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= e(BASE_URL) ?>/assets/js/map.js"></script>
<?php endif; ?>
</body></html>
