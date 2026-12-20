<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect('dashboard/index.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') $errors[] = 'Ελέγξτε το email και τον κωδικό πρόσβασης.';
    if (!$errors) {
        $stmt = db()->prepare('SELECT u.id, u.username, u.password_hash, u.role_id, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = (int)$user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];
            redirect('dashboard/index.php');
        }
        $errors[] = 'Τα στοιχεία σύνδεσης δεν είναι σωστά.';
    }
}
$pageTitle = 'Σύνδεση';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap"><div class="auth-card">
  <span class="eyebrow">Καλώς ήρθατε ξανά</span><h1>Σύνδεση</h1><p class="muted">Συνδεθείτε για να μεταβείτε στο προσωπικό σας περιβάλλον.</p>
  <?php if ($message = get_flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
  <?php if ($errors): ?><div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
  <form method="post" id="login-form" novalidate><?= csrf_field() ?>
    <label for="email">Email</label><input id="email" type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>">
    <label for="password">Κωδικός πρόσβασης</label><input id="password" type="password" name="password" required autocomplete="current-password">
    <button class="btn btn-primary btn-full" type="submit">Σύνδεση</button>
  </form>
  <p class="form-foot">Δεν έχετε λογαριασμό; <a href="register.php">Κάντε εγγραφή</a>.</p>
</div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
