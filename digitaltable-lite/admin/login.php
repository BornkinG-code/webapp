<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (admin_login($username, $password)) {
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid credentials.';
}

$pageTitle = 'Admin Login';
include __DIR__ . '/../includes/header.php';
?>
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
  <div class="card shadow-lg p-4" style="max-width:420px;width:100%">
    <h3 class="mb-3">DigitalTable Lite</h3>
    <p class="text-muted">Admin Sign In</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
      <button class="btn btn-dark w-100">Login</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
