<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reporter_name = $_POST['reporter_name'];
    $computer_number = $_POST['computer_number'];
    $description = $_POST['description'];
    $report_date = date('Y-m-d');
    $stmt = $mysqli->prepare("INSERT INTO damage_reports (reporter_name, computer_number, description, report_date) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss', $reporter_name, $computer_number, $description, $report_date);
    $stmt->execute();
    $_SESSION['flash'] = 'Laporan terkirim';
    header('Location: damage_report.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan Kerusakan - Lab Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">
    <a class="navbar-brand" href="booking_cards.php">
      <i class="fas fa-flask me-2"></i>Lab Management
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="booking_cards.php">
            <i class="fas fa-calendar-check me-1"></i>Booking Lab
          </a>
        </li>
        <?php if(is_admin()): ?>
        <li class="nav-item">
          <a class="nav-link" href="admin/dashboard.php">
            <i class="fas fa-tachometer-alt me-1"></i>Admin Panel
          </a>
        </li>
        <?php endif; ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
            <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['name']) ?>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-custom">
        <div class="card-header">
          <h4 class="mb-0">
            <i class="fas fa-exclamation-triangle me-2"></i>Laporan Kerusakan
          </h4>
        </div>
        <div class="card-body">
          <?php if (!empty($_SESSION['flash'])): ?>
            <div class="alert alert-success">
              <i class="fas fa-check-circle me-2"></i>
              <?= $_SESSION['flash'] ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
          <?php endif; ?>
          
          <form method="post">
            <div class="mb-3">
              <label class="form-label">
                <i class="fas fa-user me-2"></i>Nama Pelapor
              </label>
              <input type="text" name="reporter_name" class="form-control" placeholder="Masukkan nama pelapor" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">
                <i class="fas fa-desktop me-2"></i>Nomor Komputer
              </label>
              <input type="text" name="computer_number" class="form-control" placeholder="Contoh: PC-01" required>
            </div>
            
            <div class="mb-4">
              <label class="form-label">
                <i class="fas fa-file-alt me-2"></i>Deskripsi Kerusakan
              </label>
              <textarea name="description" class="form-control" rows="5" placeholder="Jelaskan detail kerusakan yang terjadi..." required></textarea>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
              <a href="booking_cards.php" class="btn btn-outline-primary me-md-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane me-2"></i>Kirim Laporan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
