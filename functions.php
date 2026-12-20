<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . '/' . ltrim($path, '/')); exit; }
function is_logged_in(): bool { return isset($_SESSION['user_id'], $_SESSION['role_id']); }
function require_login(): void { if (!is_logged_in()) { set_flash('error', 'Συνδεθείτε για να συνεχίσετε.'); redirect('login.php'); } }
function require_role(string $role): void {
    require_login();
    if (($_SESSION['role_name'] ?? '') !== $role) {
        http_response_code(403);
        $pageTitle = 'Forbidden Action';
        require __DIR__ . '/header.php';
        echo '<main class="container forbidden"><div class="alert alert-error"><h1>Forbidden Action</h1><p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p><a class="btn btn-primary" href="' . e(BASE_URL . '/dashboard/index.php') . '">Επιστροφή στο dashboard</a></div></main>';
        require __DIR__ . '/footer.php';
        exit;
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(400); exit('Μη έγκυρο αίτημα (CSRF validation failed).');
    }
}
function set_flash(string $type, string $message): void { $_SESSION['flash'][$type] = $message; }
function get_flash(string $type): ?string {
    $message = $_SESSION['flash'][$type] ?? null;
    unset($_SESSION['flash'][$type]);
    return $message;
}
