<?php
ob_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) { ob_end_clean(); header('Location: booking_cards.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'siswa';

    // Validasi role hanya siswa atau guru (tidak bisa daftar sebagai admin)
    if (!in_array($role, ['siswa', 'guru'])) $role = 'siswa';

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Semua field wajib diisi.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $check = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        if ($check) {
            $check->bind_param('s', $email);
            $check->execute();
            $check->store_result();
            if ($check->num_rows > 0) {
                $error = "Email sudah terdaftar. Silakan login.";
            }
            $check->close();
        }

        if (empty($error)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param('ssss', $name, $email, $hashed, $role);
                if ($stmt->execute()) {
                    $stmt->close();
                    ob_end_clean();
                    header('Location: login.php?registered=1');
                    exit;
                } else {
                    $error = "Gagal mendaftar: " . $stmt->error;
                    $stmt->close();
                }
            } else {
                $error = "Query error: " . $mysqli->error;
            }
        }
    }
}
$selected_role = $_POST['role'] ?? 'siswa';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Lab Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-background">
  <div class="auth-card">
    <div class="text-center mb-4">
      <div class="mb-3">
        <i class="fas fa-user-plus fa-3x text-gradient"></i>
      </div>
      <h2>Daftar Akun</h2>
      <p class="subtitle">Buat akun baru untuk mengakses sistem</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">
          <i class="fas fa-user me-2"></i>Nama Lengkap
        </label>
        <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap"
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">
          <i class="fas fa-envelope me-2"></i>Email
        </label>
        <input type="email" name="email" class="form-control" placeholder="nama@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">
          <i class="fas fa-lock me-2"></i>Password
        </label>
        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
      </div>

      <div class="mb-3">
        <label class="form-label">
          <i class="fas fa-id-badge me-2"></i>Daftar Sebagai
        </label>
        <div class="role-selector">
          <label class="role-option <?= $selected_role === 'siswa' ? 'active' : '' ?>">
            <input type="radio" name="role" value="siswa" <?= $selected_role === 'siswa' ? 'checked' : '' ?>>
            <div class="role-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="role-label">Siswa</div>
            <div class="role-desc">Booking perlu persetujuan admin</div>
          </label>
          <label class="role-option <?= $selected_role === 'guru' ? 'active' : '' ?>">
            <input type="radio" name="role" value="guru" <?= $selected_role === 'guru' ? 'checked' : '' ?>>
            <div class="role-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="role-label">Guru</div>
            <div class="role-desc">Booking langsung disetujui</div>
          </label>
        </div>
      </div>

      <button type="submit" class="btn btn-success w-100 mb-3">
        <i class="fas fa-check-circle me-2"></i>Daftar Sekarang
      </button>
    </form>

    <div class="text-center mt-3">
      <p class="text-muted mb-0">Sudah punya akun?</p>
      <a href="login.php" class="btn btn-outline-primary w-100 mt-2">
        <i class="fas fa-sign-in-alt me-2"></i>Login
      </a>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.role-option input[type=radio]').forEach(radio => {
  radio.addEventListener('change', () => {
    document.querySelectorAll('.role-option').forEach(el => el.classList.remove('active'));
    radio.closest('.role-option').classList.add('active');
  });
});
</script>
</body>
</html>
