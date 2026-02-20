<?php
ob_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$labs = get_labs();
$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
$user_role = $_SESSION['role'];

// Ambil riwayat booking milik user ini
$my_bookings = [];
$bq = $mysqli->prepare("SELECT * FROM bookings_node WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
if ($bq) {
    $bq->bind_param('i', $user_id);
    $bq->execute();
    $my_bookings = $bq->get_result()->fetch_all(MYSQLI_ASSOC);
    $bq->close();
}

$booking_success = $_SESSION['booking_success'] ?? '';
$booking_error   = $_SESSION['booking_error'] ?? '';
unset($_SESSION['booking_success'], $_SESSION['booking_error']);

// Warna gradient per lab (cycling)
$gradients = [
    'linear-gradient(135deg,#6366f1,#a855f7)',
    'linear-gradient(135deg,#3b82f6,#06b6d4)',
    'linear-gradient(135deg,#10b981,#84cc16)',
    'linear-gradient(135deg,#f59e0b,#ef4444)',
    'linear-gradient(135deg,#ec4899,#f97316)',
    'linear-gradient(135deg,#8b5cf6,#06b6d4)',
];
$icons = ['fa-desktop','fa-server','fa-laptop','fa-microchip','fa-database','fa-network-wired'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Booking Lab - Lab Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* Critical dark theme overrides — load after Bootstrap */
    *,*::before,*::after{box-sizing:border-box}
    body.dark-body{background:#0f1117!important;color:#e2e8f0!important;font-family:'Inter',sans-serif!important;min-height:100vh}
    .dark-navbar{background:#161b27!important;border-bottom:1px solid rgba(255,255,255,.08)!important;position:sticky;top:0;z-index:1000;box-shadow:0 2px 20px rgba(0,0,0,.4)}
    .dark-nav-inner{max-width:1400px;margin:0 auto;padding:.75rem 2rem;display:flex;align-items:center;gap:1.5rem;flex-wrap:nowrap}
    .nav-brand{display:flex;align-items:center;gap:.6rem;color:#fff!important;text-decoration:none!important;font-size:1.1rem;flex-shrink:0}
    .nav-brand i{color:#818cf8;font-size:1.2rem}
    .nav-brand span{color:#8896a8;font-weight:400}.nav-brand strong{color:#fff}
    .nav-tabs-center{display:flex;align-items:center;gap:.25rem;flex:1;justify-content:center}
    .nav-tab{padding:.45rem 1rem;border-radius:8px;color:#8896a8!important;text-decoration:none!important;font-size:.85rem;font-weight:500;transition:all .2s;display:inline-flex;align-items:center;white-space:nowrap}
    .nav-tab:hover{background:rgba(255,255,255,.07);color:#e2e8f0!important}
    .nav-tab.active{background:rgba(99,102,241,.2);color:#818cf8!important}
    .nav-user-area{margin-left:auto;flex-shrink:0}
    .user-info-pill{display:flex;align-items:center;gap:.6rem;background:#1e2535;border-radius:40px;padding:.35rem .85rem .35rem .35rem;border:1px solid rgba(255,255,255,.08)}
    .user-avatar{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#a855f7);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;color:#fff}
    .user-meta{display:flex;flex-direction:column}
    .user-name{font-size:.8rem;font-weight:600;color:#e2e8f0;line-height:1.2}
    .user-role-badge{font-size:.58rem;font-weight:700;padding:.08rem .4rem;border-radius:4px;letter-spacing:.4px;width:fit-content}
    .role-admin{background:rgba(239,68,68,.2);color:#f87171}
    .role-guru{background:rgba(16,185,129,.2);color:#34d399}
    .role-siswa{background:rgba(99,102,241,.2);color:#818cf8}
    .logout-btn{color:#8896a8;padding:.25rem .4rem;border-radius:6px;text-decoration:none!important;transition:color .2s;font-size:.9rem}
    .logout-btn:hover{color:#f87171}
    .dark-hero{background:linear-gradient(135deg,rgba(99,102,241,.12),rgba(168,85,247,.08));border-bottom:1px solid rgba(255,255,255,.06);padding:2.5rem 0}
    .dark-hero-inner{max-width:1400px;margin:0 auto;padding:0 2rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}
    .hero-text h1{font-size:1.8rem;font-weight:800;color:#fff;margin-bottom:.3rem}
    .hero-text p{color:#8896a8;font-size:.9rem}
    .hero-notice{padding:.7rem 1.1rem;border-radius:12px;font-size:.85rem;font-weight:500;display:inline-flex;align-items:center}
    .notice-warning{background:rgba(245,158,11,.12);color:#fbbf24;border:1px solid rgba(245,158,11,.25)}
    .notice-success{background:rgba(16,185,129,.12);color:#34d399;border:1px solid rgba(16,185,129,.25)}
    .dark-main{max-width:1400px;margin:0 auto;padding:2rem}
    .dark-alert{padding:1rem 1.25rem;border-radius:12px;margin-bottom:1.5rem;font-weight:500;display:flex;align-items:center;gap:.5rem}
    .alert-s{background:rgba(16,185,129,.12);color:#34d399;border:1px solid rgba(16,185,129,.25)}
    .alert-e{background:rgba(239,68,68,.12);color:#f87171;border:1px solid rgba(239,68,68,.25)}
    .alert-close{margin-left:auto;background:none;border:none;color:inherit;font-size:1.2rem;cursor:pointer;line-height:1}
    .content-section{display:none}.content-section.active{display:block}
    .section-header{margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem}
    .section-header h2{font-size:1.25rem;font-weight:700;color:#fff}
    .section-header p{color:#8896a8;font-size:.85rem;margin-top:.1rem}
    .lab-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem}
    .dark-lab-card{background:#1a2236!important;border-radius:16px;overflow:hidden;border:1px solid rgba(255,255,255,.07);cursor:pointer;transition:all .3s cubic-bezier(.4,0,.2,1)}
    .dark-lab-card:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,.5);border-color:rgba(99,102,241,.5)}
    .lab-card-thumb{height:135px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
    .lab-card-thumb i{font-size:2.8rem;color:rgba(255,255,255,.9);position:relative;z-index:1}
    .lab-card-glow{position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(255,255,255,.12) 0%,transparent 70%)}
    .lab-card-body{padding:1.1rem}
    .lab-card-body h3{font-size:1rem;font-weight:700;color:#fff!important;margin-bottom:.3rem}
    .lab-card-body p{font-size:.8rem;color:#8896a8;margin-bottom:.75rem}
    .lab-card-footer{display:flex;align-items:center;justify-content:space-between;font-size:.8rem}
    .lab-card-footer span:first-child{color:#8896a8}
    .book-btn{background:linear-gradient(135deg,#6366f1,#a855f7);color:#fff!important;padding:.38rem .85rem;border-radius:8px;font-weight:600;font-size:.78rem}
    .dark-table-wrap{background:#1a2236;border-radius:16px;border:1px solid rgba(255,255,255,.07);overflow:auto}
    .dark-table{width:100%;border-collapse:collapse}
    .dark-table thead{background:#212d42}
    .dark-table thead th{padding:.85rem 1rem;text-align:left;font-size:.7rem;font-weight:700;letter-spacing:.7px;text-transform:uppercase;color:#8896a8;border-bottom:1px solid rgba(255,255,255,.07);white-space:nowrap}
    .dark-table tbody td{padding:.85rem 1rem;border-bottom:1px solid rgba(255,255,255,.04);font-size:.875rem;vertical-align:middle;color:#e2e8f0}
    .dark-table tbody tr:last-child td{border-bottom:none}
    .dark-table tbody tr:hover td{background:rgba(255,255,255,.03)}
    .status-badge{padding:.28rem .7rem;border-radius:20px;font-size:.68rem;font-weight:700;letter-spacing:.4px;text-transform:uppercase;white-space:nowrap}
    .status-pending{background:rgba(245,158,11,.18);color:#fbbf24}
    .status-approved{background:rgba(16,185,129,.18);color:#34d399}
    .status-rejected{background:rgba(239,68,68,.18);color:#f87171}
    .empty-state{text-align:center;padding:4rem 2rem;color:#8896a8}
    .empty-state i{font-size:3rem;margin-bottom:1rem;opacity:.3;display:block}
    .empty-state h3{font-size:1.1rem;color:#e2e8f0;margin-bottom:.5rem}
    .btn-dark-primary{display:inline-flex;align-items:center;gap:.5rem;padding:.7rem 1.4rem;border-radius:12px;background:linear-gradient(135deg,#6366f1,#a855f7);color:#fff!important;font-weight:700;font-size:.88rem;border:none;cursor:pointer;text-decoration:none!important;transition:all .25s;box-shadow:0 4px 20px rgba(99,102,241,.35)}
    .btn-dark-primary:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(99,102,241,.5)}
    .btn-dark-primary.w-100{width:100%;justify-content:center}
    .dark-modal-overlay{position:fixed;inset:0;z-index:1050;background:rgba(0,0,0,.8);backdrop-filter:blur(5px);display:flex;align-items:center;justify-content:center;padding:1rem;opacity:0;pointer-events:none;transition:opacity .25s}
    .dark-modal-overlay.show{opacity:1;pointer-events:all}
    .dark-modal{background:#1a2236!important;border-radius:20px;border:1px solid rgba(255,255,255,.1);box-shadow:0 30px 80px rgba(0,0,0,.8);width:100%;max-width:480px;transform:scale(.96);transition:transform .25s}
    .dark-modal-overlay.show .dark-modal{transform:scale(1)}
    .dark-modal-header{padding:1.1rem 1.4rem;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,rgba(99,102,241,.15),rgba(168,85,247,.1));border-radius:20px 20px 0 0}
    .dark-modal-header h3{font-size:.95rem;font-weight:700;color:#fff;margin:0}
    .modal-close-btn{background:rgba(255,255,255,.08);border:none;color:#e2e8f0;width:28px;height:28px;border-radius:7px;cursor:pointer;font-size:1rem;display:flex;align-items:center;justify-content:center;transition:background .2s}
    .modal-close-btn:hover{background:rgba(239,68,68,.3);color:#f87171}
    .dark-modal-body{padding:1.4rem}
    .dark-form-group{margin-bottom:1rem}
    .dark-form-group label{display:block;font-size:.8rem;font-weight:600;color:#8896a8;margin-bottom:.35rem}
    .dark-input{width:100%;padding:.65rem .9rem;border-radius:10px;background:#0f1117!important;border:1.5px solid rgba(255,255,255,.1);color:#e2e8f0!important;font-size:.88rem;font-family:inherit;transition:border-color .2s}
    .dark-input:focus{outline:none;border-color:#6366f1}
    .dark-input::placeholder{color:#4a5568}
    .dark-form-row{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
    .modal-role-notice{padding:.6rem .9rem;border-radius:10px;font-size:.78rem;display:flex;align-items:center;margin-top:.75rem}
    .notice-warning-sm{background:rgba(245,158,11,.1);color:#fbbf24;border:1px solid rgba(245,158,11,.2)}
    .notice-success-sm{background:rgba(16,185,129,.1);color:#34d399;border:1px solid rgba(16,185,129,.2)}
    .nav-badge{background:#6366f1;color:#fff;font-size:.6rem;font-weight:700;width:16px;height:16px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-left:.3rem}
    @media(max-width:768px){
      .dark-nav-inner{flex-wrap:wrap;gap:.5rem}
      .nav-tabs-center{order:3;width:100%;overflow-x:auto;gap:.2rem}
      .nav-user-area{margin-left:auto}
      .lab-grid{grid-template-columns:1fr 1fr}
      .dark-main{padding:1rem}
    }
    @media(max-width:480px){.lab-grid{grid-template-columns:1fr}.hero-text h1{font-size:1.4rem}}
  </style>
</head>
<body class="dark-body">

<!-- ========== NAVBAR ========== -->
<nav class="dark-navbar">
  <div class="dark-nav-inner">
    <a href="booking_cards.php" class="nav-brand">
      <i class="fas fa-flask-vial"></i>
      <span>Lab<strong>Management</strong></span>
    </a>

    <div class="nav-tabs-center">
      <a href="#booking-section" class="nav-tab active" id="tab-booking">
        <i class="fas fa-calendar-plus me-1"></i>Booking Lab
      </a>
      <a href="#history-section" class="nav-tab" id="tab-history">
        <i class="fas fa-history me-1"></i>Riwayat Saya
        <?php if(count($my_bookings) > 0): ?>
          <span class="nav-badge"><?= count($my_bookings) ?></span>
        <?php endif; ?>
      </a>
      <a href="damage_report.php" class="nav-tab">
        <i class="fas fa-wrench me-1"></i>Kerusakan
      </a>
      <?php if(is_admin()): ?>
      <a href="admin/dashboard.php" class="nav-tab nav-tab-admin">
        <i class="fas fa-shield-alt me-1"></i>Admin Panel
      </a>
      <?php endif; ?>
    </div>

    <div class="nav-user-area">
      <div class="user-info-pill">
        <div class="user-avatar">
          <?= strtoupper(substr($user_name, 0, 1)) ?>
        </div>
        <div class="user-meta">
          <span class="user-name"><?= htmlspecialchars($user_name) ?></span>
          <span class="user-role-badge role-<?= $user_role ?>"><?= strtoupper($user_role) ?></span>
        </div>
        <a href="logout.php" class="logout-btn" title="Logout">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- ========== HERO SECTION ========== -->
<div class="dark-hero">
  <div class="dark-hero-inner">
    <div class="hero-text">
      <h1>🔬 Booking Laboratorium</h1>
      <p>Pilih lab yang tersedia dan ajukan peminjaman ruangan</p>
    </div>
    <?php if($user_role === 'siswa'): ?>
    <div class="hero-notice notice-warning">
      <i class="fas fa-clock me-2"></i>
      Booking sebagai <strong>Siswa</strong> memerlukan persetujuan admin
    </div>
    <?php elseif($user_role === 'guru'): ?>
    <div class="hero-notice notice-success">
      <i class="fas fa-check-circle me-2"></i>
      Booking sebagai <strong>Guru</strong> langsung disetujui otomatis
    </div>
    <?php endif; ?>
  </div>
</div>

<div class="dark-main">

  <!-- ========== FLASH MESSAGES ========== -->
  <?php if ($booking_success): ?>
  <div class="dark-alert alert-s">
    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($booking_success) ?>
    <button class="alert-close" onclick="this.parentElement.remove()">×</button>
  </div>
  <?php endif; ?>
  <?php if ($booking_error): ?>
  <div class="dark-alert alert-e">
    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($booking_error) ?>
    <button class="alert-close" onclick="this.parentElement.remove()">×</button>
  </div>
  <?php endif; ?>

  <!-- ========== BOOKING SECTION ========== -->
  <section id="booking-section" class="content-section active">
    <div class="section-header">
      <h2><i class="fas fa-th-large me-2"></i>Pilih Laboratorium</h2>
      <p>Klik kartu lab untuk melakukan booking</p>
    </div>

    <div class="lab-grid">
      <?php foreach($labs as $i => $lab):
        $grad = $gradients[$i % count($gradients)];
        $icon = $icons[$i % count($icons)];
      ?>
      <div class="dark-lab-card" onclick="openBookingModal(<?= $lab['id'] ?>, '<?= htmlspecialchars(addslashes($lab['name'])) ?>')">
        <div class="lab-card-thumb" style="background:<?= $grad ?>">
          <i class="fas <?= $icon ?>"></i>
          <div class="lab-card-glow"></div>
        </div>
        <div class="lab-card-body">
          <h3><?= htmlspecialchars($lab['name']) ?></h3>
          <p><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($lab['location']) ?></p>
          <div class="lab-card-footer">
            <span><i class="fas fa-desktop me-1"></i><?= $lab['capacity'] ?> PC</span>
            <span class="book-btn">
              <i class="fas fa-calendar-check me-1"></i>Booking
            </span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ========== HISTORY SECTION ========== -->
  <section id="history-section" class="content-section">
    <div class="section-header">
      <h2><i class="fas fa-history me-2"></i>Riwayat Booking Saya</h2>
      <p>Daftar booking yang sudah Anda ajukan</p>
    </div>

    <?php if (empty($my_bookings)): ?>
    <div class="empty-state">
      <i class="fas fa-calendar-times"></i>
      <h3>Belum ada booking</h3>
      <p>Anda belum pernah melakukan booking lab</p>
      <a href="#booking-section" class="btn-dark-primary" onclick="showSection('booking')">Booking Sekarang</a>
    </div>
    <?php else: ?>
    <div class="dark-table-wrap">
      <table class="dark-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Lab</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Keperluan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($my_bookings as $idx => $b): ?>
          <tr>
            <td><?= $idx + 1 ?></td>
            <td><strong><?= htmlspecialchars($b['lab_name']) ?></strong></td>
            <td><?= date('d M Y', strtotime($b['date'])) ?></td>
            <td><?= substr($b['start_time'],0,5) ?> – <?= substr($b['end_time'],0,5) ?></td>
            <td><?= htmlspecialchars($b['purpose'] ?? '-') ?></td>
            <td><span class="status-badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </section>

</div><!-- /.dark-main -->

<!-- ========== MODAL BOOKING ========== -->
<div id="bookingModal" class="dark-modal-overlay" onclick="closeModalOutside(event)">
  <div class="dark-modal">
    <div class="dark-modal-header">
      <h3 id="modalLabTitle"><i class="fas fa-calendar-plus me-2"></i>Booking Lab</h3>
      <button class="modal-close-btn" onclick="closeModal()">×</button>
    </div>
    <div class="dark-modal-body">
      <form action="booking_action.php" method="POST" id="bookingForm">
        <input type="hidden" name="lab_id" id="modal_lab_id">

        <?php if($user_role === 'siswa'): ?>
        <div class="dark-form-group">
          <label><i class="fas fa-users me-2"></i>Kelas</label>
          <input type="text" name="class" class="dark-input" placeholder="Contoh: XII-RPL-1">
        </div>
        <?php else: ?>
        <input type="hidden" name="class" value="-">
        <?php endif; ?>

        <div class="dark-form-group">
          <label><i class="fas fa-book-open me-2"></i>Keperluan / Mata Pelajaran</label>
          <input type="text" name="purpose" class="dark-input" placeholder="Contoh: Praktikum Jaringan" required>
        </div>

        <div class="dark-form-group">
          <label><i class="fas fa-calendar me-2"></i>Tanggal</label>
          <input type="date" name="date" class="dark-input" required
                 min="<?= date('Y-m-d') ?>">
        </div>

        <div class="dark-form-row">
          <div class="dark-form-group">
            <label><i class="fas fa-clock me-2"></i>Jam Mulai</label>
            <input type="time" name="start_time" class="dark-input" required>
          </div>
          <div class="dark-form-group">
            <label><i class="fas fa-clock me-2"></i>Jam Selesai</label>
            <input type="time" name="end_time" class="dark-input" required>
          </div>
        </div>

        <?php if($user_role === 'siswa'): ?>
        <div class="modal-role-notice notice-warning-sm">
          <i class="fas fa-info-circle me-1"></i>
          Booking akan berstatus <strong>Pending</strong> sampai admin menyetujui
        </div>
        <?php else: ?>
        <div class="modal-role-notice notice-success-sm">
          <i class="fas fa-check-circle me-1"></i>
          Booking akan langsung <strong>Disetujui</strong> otomatis
        </div>
        <?php endif; ?>

        <button type="submit" class="btn-dark-primary w-100 mt-3">
          <i class="fas fa-paper-plane me-2"></i>Kirim Booking
        </button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Tabs
document.querySelectorAll('.nav-tab').forEach(tab => {
  tab.addEventListener('click', e => {
    const href = tab.getAttribute('href');
    if (href && href.startsWith('#')) {
      e.preventDefault();
      const target = href.replace('#','').replace('-section','');
      showSection(target);
    }
    document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
  });
});

function showSection(name) {
  document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
  const el = document.getElementById(name + '-section');
  if (el) el.classList.add('active');
}

// Modal
function openBookingModal(labId, labName) {
  document.getElementById('modal_lab_id').value = labId;
  document.getElementById('modalLabTitle').innerHTML = '<i class="fas fa-calendar-plus me-2"></i>Booking – ' + labName;
  document.getElementById('bookingModal').classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeModal() {
  document.getElementById('bookingModal').classList.remove('show');
  document.body.style.overflow = '';
}
function closeModalOutside(e) {
  if (e.target === document.getElementById('bookingModal')) closeModal();
}

// Hash navigation
if (window.location.hash === '#history-section') {
  showSection('history');
  document.getElementById('tab-history')?.classList.add('active');
  document.getElementById('tab-booking')?.classList.remove('active');
}
</script>
</body>
</html>
