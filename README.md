# CN5006 – Σύστημα Δημοτικής Βιβλιοθήκης (Α΄ Μέρος)

## Απαιτήσεις
- XAMPP με Apache, PHP 8.1+ και MySQL/MariaDB
- Browser με JavaScript ενεργοποιημένο
- Internet για Google Fonts, Leaflet και OpenStreetMap tiles

## Εγκατάσταση σε XAMPP
1. Αποσυμπιέστε τον φάκελο `CN5006_Library_Project` μέσα στο `C:\xampp\htdocs\`.
2. Εκκινήστε Apache και MySQL από το XAMPP Control Panel.
3. Ανοίξτε `http://localhost/phpmyadmin`.
4. Επιλέξτε Import και εισαγάγετε το αρχείο `database/library.sql`.
   - Το SQL δημιουργεί τη βάση `cn5006_library` και τους πίνακες.
5. Ελέγξτε το `config/config.php`:
   - DB_HOST: `127.0.0.1`
   - DB_NAME: `cn5006_library`
   - DB_USER: `root`
   - DB_PASS: κενό (προεπιλογή XAMPP)
   - BASE_URL: `/CN5006_Library_Project`
6. Ανοίξτε `http://localhost/CN5006_Library_Project/`.

## Δοκιμαστικοί κωδικοί εγγραφής
- Ρόλος Μέλος: `MEMB2026`
- Ρόλος Βιβλιοθηκονόμος: `LIBR2026`

Οι παραπάνω είναι οι κωδικοί που ορίζει η εκφώνηση για το πλαίσιο της εργασίας. Σε πραγματική εγκατάσταση θα πρέπει να φυλάσσονται σε ασφαλή ρύθμιση server και να αλλάζουν.

## Βασικές δοκιμές
1. Κάντε εγγραφή χρήστη με ρόλο Μέλος και συνδεθείτε.
2. Ελέγξτε ότι εμφανίζεται το μενού μέλους.
3. Ανοίξτε απευθείας `dashboard/librarian/users.php`. Πρέπει να εμφανιστεί `Forbidden Action`.
4. Αποσυνδεθείτε και δοκιμάστε να ανοίξετε το dashboard. Πρέπει να μεταφερθείτε στη σύνδεση.
5. Επαναλάβετε με λογαριασμό Βιβλιοθηκονόμου και δοκιμάστε την πρόσβαση σε σελίδα μέλους.
6. Ελέγξτε την εμφάνιση σε desktop και mobile μέσω Developer Tools του browser.

## Έλεγχος κώδικα
Έγινε έλεγχος σύνταξης με `php -l` σε όλα τα αρχεία PHP και δεν εντοπίστηκαν συντακτικά σφάλματα. Δεν έχει πραγματοποιηθεί πλήρης δοκιμή με MySQL/XAMPP σε αυτό το περιβάλλον.

## Σημεία που πρέπει να προσαρμοστούν πριν από την παρουσίαση
- Η διεύθυνση και οι συντεταγμένες του marker στον `assets/js/map.js`.
- Το URL του GitHub repository στην έκθεση.
- Τα πραγματικά screenshots από την εκτελούμενη εφαρμογή στην έκθεση.
- Το `BASE_URL` αν αλλάξει το όνομα του φακέλου.

## Ασφάλεια και σχεδιαστικές σημειώσεις
Η εφαρμογή χρησιμοποιεί PDO prepared statements, `password_hash`/`password_verify`, session regeneration, HttpOnly/SameSite cookies, CSRF tokens και escaping εξόδου. Η διαθεσιμότητα αντιτύπου για κράτηση στο Β΄ Μέρος πρέπει να ελέγχεται μέσα σε transaction με `SELECT ... FOR UPDATE`, ώστε να αποφεύγονται ταυτόχρονες κρατήσεις του ίδιου αντιτύπου.

## Περιεχόμενα
- `index.php`: δημόσια αρχική σελίδα
- `register.php`, `login.php`, `logout.php`: σύστημα χρηστών
- `dashboard/`: κοινό dashboard και role-specific placeholders
- `config/`: ρυθμίσεις σύνδεσης και κωδικοί εγγραφής
- `includes/`: κοινές συναρτήσεις, bootstrap και layout
- `database/library.sql`: export / δημιουργία βάσης
- `docs/ER_DIAGRAM.md`: ER διάγραμμα
- `report/report.md`: έκθεση Α΄ Μέρους
