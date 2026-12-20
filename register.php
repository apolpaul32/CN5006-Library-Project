<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) { redirect('dashboard/index.php'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $roleName = $_POST['role'] ?? '';
    $registrationCode = trim($_POST['registration_code'] ?? '');

    if (!preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $username)) $errors[] = 'Το username πρέπει να έχει 3–30 χαρακτήρες (γράμματα, αριθμούς, τελεία, _ ή -).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Εισαγάγετε έγκυρη διεύθυνση email.';
    if (strlen($password) < 8) $errors[] = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    if (!in_array($roleName, ['Μέλος', 'Βιβλιοθηκονόμος'], true)) $errors[] = 'Επιλέξτε έγκυρο ρόλο.';
    $expectedCode = $roleName === 'Μέλος' ? MEMBER_REGISTRATION_CODE : ($roleName === 'Βιβλιοθηκονόμος' ? LIBRARIAN_REGISTRATION_CODE : '');
    if ($expectedCode === '' || !hash_equals($expectedCode, $registrationCode)) $errors[] = 'Ο ειδικός κωδικός εγγραφής δεν είναι σωστός.';

    if (!$errors) {
        try {
            $stmt = db()->prepare('SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1');
            $stmt->execute(['email' => $email, 'username' => $username]);
            if ($stmt->fetch()) {
                $errors[] = 'Το email ή το username χρησιμοποιείται ήδη.';
            } else {
                $roleStmt = db()->prepare('SELECT id FROM roles WHERE name = ?');
                $roleStmt->execute([$roleName]);
                $roleId = $roleStmt->fetchColumn();
                $insert = db()->prepare('INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)');
                $insert->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $roleId]);
                set_flash('success', 'Η εγγραφή ολοκληρώθηκε. Μπορείτε τώρα να συνδεθείτε.');
                redirect('login.php');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Παρουσιάστηκε σφάλμα κατά την εγγραφή. Δοκιμάστε ξανά.';
        }
    }
}
$pageTitle = 'Εγγραφή';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap"><div class="auth-card">
  <span class="eyebrow">Δημιουργία λογαριασμού</span><h1>Εγγραφή χρήστη</h1>
  <p class="muted">Συμπληρώστε τα στοιχεία σας και τον κωδικό που αντιστοιχεί στον ρόλο σας.</p>
  <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form method="post" id="register-form" novalidate>
    <?= csrf_field() ?>
    <label for="username">Username</label><input id="username" name="username" required minlength="3" maxlength="30" autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>">
    <label for="email">Email</label><input id="email" type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>">
    <label for="password">Κωδικός πρόσβασης</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
    <label for="role">Ρόλος</label><select id="role" name="role" required><option value="">Επιλέξτε ρόλο</option><option value="Μέλος">Μέλος</option><option value="Βιβλιοθηκονόμος">Βιβλιοθηκονόμος</option></select>
    <label for="registration_code">Ειδικός κωδικός εγγραφής</label><input id="registration_code" name="registration_code" required autocomplete="off">
    <button class="btn btn-primary btn-full" type="submit">Δημιουργία λογαριασμού</button>
  </form>
  <p class="form-foot">Έχετε ήδη λογαριασμό; <a href="login.php">Συνδεθείτε</a>.</p>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
