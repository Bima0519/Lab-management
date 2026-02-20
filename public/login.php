<?php
ob_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
if (is_logged_in()) { ob_end_clean(); header('Location: booking_cards.php'); exit; }
$registered = isset($_GET['registered']) && $_GET['registered'] == '1';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = find_user_by_email($email);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];
        ob_end_clean();
        header('Location: booking_cards.php');
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Lab Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-background">
  <div class="auth-card">
    <div class="text-center mb-4">
      <div class="mb-3">
        <i class="fas fa-flask fa-3x text-gradient"></i>
      </div>
      <h2>Selamat Datang</h2>
      <p class="subtitle">Masuk ke Lab Management System</p>
    </div>
    
    <?php if ($registered): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i>
        Registrasi berhasil! Silakan login dengan akun Anda.
      </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>
    
    <form method="post">
      <div class="mb-3">
        <label class="form-label">
          <i class="fas fa-envelope me-2"></i>Email
        </label>
        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
      </div>
      
      <div class="mb-3">
        <label class="form-label">
          <i class="fas fa-lock me-2"></i>Password
        </label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>
      
      <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="fas fa-sign-in-alt me-2"></i>Login
      </button>
    </form>
    
    <div class="text-center mt-4">
      <p class="text-muted mb-0">Belum punya akun?</p>
      <a href="register.php" class="btn btn-outline-primary w-100 mt-2">
        <i class="fas fa-user-plus me-2"></i>Register sebagai user
      </a>
    </div>
  </div>
</div>
</body>
</html>
