<?php
ob_start();
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();

// Statistik
$total   = $mysqli->query("SELECT COUNT(*) FROM bookings_node")->fetch_row()[0];
$pending = $mysqli->query("SELECT COUNT(*) FROM bookings_node WHERE status='pending'")->fetch_row()[0];
$approved= $mysqli->query("SELECT COUNT(*) FROM bookings_node WHERE status='approved'")->fetch_row()[0];
$rejected= $mysqli->query("SELECT COUNT(*) FROM bookings_node WHERE status='rejected'")->fetch_row()[0];

// Filter
$filter = $_GET['status'] ?? 'all';
$where  = $filter !== 'all' ? "WHERE status='".mysqli_real_escape_string($mysqli, $filter)."'" : '';
$bk = $mysqli->query("SELECT bn.*, u.email FROM bookings_node bn LEFT JOIN users u ON bn.user_id=u.id $where ORDER BY bn.created_at DESC")->fetch_all(MYSQLI_ASSOC);

$dr = $mysqli->query("SELECT * FROM damage_reports ORDER BY report_date DESC")->fetch_all(MYSQLI_ASSOC);

$flash = $_SESSION['admin_success'] ?? '';
unset($_SESSION['admin_success']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Lab Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    body.dark-body{background:#0f1117!important;color:#e2e8f0!important;font-family:'Inter',sans-serif!important;min-height:100vh}
    .dark-navbar{background:#161b27!important;border-bottom:1px solid rgba(255,255,255,.08)!important;position:sticky;top:0;z-index:1000;box-shadow:0 2px 20px rgba(0,0,0,.4)}
    .dark-nav-inner{max-width:1400px;margin:0 auto;padding:.75rem 2rem;display:flex;align-items:center;gap:1.5rem}
    .nav-brand{display:flex;align-items:center;gap:.6rem;color:#fff!important;text-decoration:none!important;font-size:1.1rem}
    .nav-brand i{color:#818cf8}.nav-brand span{color:#8896a8}.nav-brand strong{color:#fff}
    .nav-tabs-center{display:flex;align-items:center;gap:.25rem;flex:1;justify-content:center}
    .nav-tab{padding:.45rem 1rem;border-radius:8px;color:#8896a8!important;text-decoration:none!important;font-size:.85rem;font-weight:500;transition:all .2s;display:inline-flex;align-items:center}
    .nav-tab:hover{background:rgba(255,255,255,.07);color:#e2e8f0!important}
    .nav-tab.active{background:rgba(99,102,241,.2);color:#818cf8!important}
    .nav-user-area{margin-left:auto}
    .user-info-pill{display:flex;align-items:center;gap:.6rem;background:#1e2535;border-radius:40px;padding:.35rem .85rem .35rem .35rem;border:1px solid rgba(255,255,255,.08)}
    .user-avatar{width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;color:#fff}
    .user-meta{display:flex;flex-direction:column}
    .user-name{font-size:.8rem;font-weight:600;color:#e2e8f0;line-height:1.2}
    .user-role-badge{font-size:.58rem;font-weight:700;padding:.08rem .4rem;border-radius:4px;letter-spacing:.4px;width:fit-content}
    .role-admin{background:rgba(239,68,68,.2);color:#f87171}
    .role-guru{background:rgba(16,185,129,.2);color:#34d399}
    .role-siswa{background:rgba(99,102,241,.2);color:#818cf8}
    .logout-btn{color:#8896a8;padding:.25rem .4rem;border-radius:6px;text-decoration:none!important;transition:color .2s}
    .logout-btn:hover{color:#f87171}
    .dark-hero{background:linear-gradient(135deg,rgba(99,102,241,.12),rgba(168,85,247,.08));border-bottom:1px solid rgba(255,255,255,.06)}
    .dark-hero-inner{max-width:1400px;margin:0 auto;padding:1.25rem 2rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}
    .hero-text h1{font-size:1.6rem;font-weight:800;color:#fff;margin-bottom:.2rem}
    .hero-text p{color:#8896a8;font-size:.88rem}
    .dark-main{max-width:1400px;margin:0 auto;padding:2rem}
    .dark-alert{padding:1rem 1.25rem;border-radius:12px;margin-bottom:1rem;font-weight:500;display:flex;align-items:center;gap:.5rem}
    .alert-s{background:rgba(16,185,129,.12);color:#34d399;border:1px solid rgba(16,185,129,.25)}
    .alert-close{margin-left:auto;background:none;border:none;color:inherit;font-size:1.2rem;cursor:pointer;line-height:1}
    .admin-stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:2rem}
    .admin-stat-card{background:#1a2236;border-radius:16px;padding:1.1rem;border:1px solid rgba(255,255,255,.07);border-left:3px solid;display:flex;align-items:center;gap:1rem;transition:transform .2s}
    .admin-stat-card:hover{transform:translateY(-3px)}
    .stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0}
    .stat-num{font-size:1.7rem;font-weight:800;color:#fff;line-height:1}
    .stat-lbl{font-size:.75rem;color:#8896a8;margin-top:.2rem}
    .section-header{margin-bottom:1.25rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem}
    .section-header h2{font-size:1.15rem;font-weight:700;color:#fff}
    .filter-pills{display:flex;gap:.4rem;flex-wrap:wrap}
    .filter-pill{padding:.3rem .75rem;border-radius:20px;font-size:.78rem;font-weight:600;border:1px solid rgba(255,255,255,.1);color:#8896a8;text-decoration:none;transition:all .2s}
    .filter-pill:hover{border-color:#6366f1;color:#818cf8}
    .filter-pill.active{background:#6366f1;color:#fff;border-color:#6366f1}
    .admin-tab-panel{display:none}.admin-tab-panel.active{display:block}
    .dark-table-wrap{background:#1a2236;border-radius:16px;border:1px solid rgba(255,255,255,.07);overflow:auto}
    .dark-table{width:100%;border-collapse:collapse}
    .dark-table thead{background:#212d42}
    .dark-table thead th{padding:.8rem 1rem;text-align:left;font-size:.68rem;font-weight:700;letter-spacing:.7px;text-transform:uppercase;color:#8896a8;border-bottom:1px solid rgba(255,255,255,.07);white-space:nowrap}
    .dark-table tbody td{padding:.8rem 1rem;border-bottom:1px solid rgba(255,255,255,.04);font-size:.85rem;vertical-align:middle;color:#e2e8f0}
    .dark-table tbody tr:last-child td{border-bottom:none}
    .dark-table tbody tr:hover td{background:rgba(255,255,255,.03)}
    .status-badge{padding:.26rem .65rem;border-radius:20px;font-size:.66rem;font-weight:700;letter-spacing:.4px;text-transform:uppercase;white-space:nowrap}
    .status-pending{background:rgba(245,158,11,.18);color:#fbbf24}
    .status-approved{background:rgba(16,185,129,.18);color:#34d399}
    .status-rejected{background:rgba(239,68,68,.18);color:#f87171}
    .action-btns{display:flex;gap:.4rem}
    .action-btn{padding:.3rem .65rem;border-radius:7px;font-size:.73rem;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:.3rem;transition:all .2s;white-space:nowrap}
    .approve-btn{background:rgba(16,185,129,.18);color:#34d399;border:1px solid rgba(16,185,129,.28)}
    .approve-btn:hover{background:rgba(16,185,129,.32);color:#34d399}
    .reject-btn{background:rgba(239,68,68,.18);color:#f87171;border:1px solid rgba(239,68,68,.28)}
    .reject-btn:hover{background:rgba(239,68,68,.32);color:#f87171}
    @media(max-width:768px){.dark-main{padding:1rem}.admin-stats-row{grid-template-columns:1fr 1fr}}
  </style>
</head>
<body class="dark-body">

<!-- NAVBAR -->
<nav class="dark-navbar">
  <div class="dark-nav-inner">
    <a href="../booking_cards.php" class="nav-brand">
      <i class="fas fa-flask-vial"></i>
      <span>Lab<strong>Admin</strong></span>
    </a>
    <div class="nav-tabs-center">
      <a href="#bookings" class="nav-tab active admin-tab" onclick="showAdminTab('bookings',this)">
        <i class="fas fa-calendar-check me-1"></i>Booking
      </a>
      <a href="#damages" class="nav-tab admin-tab" onclick="showAdminTab('damages',this)">
        <i class="fas fa-tools me-1"></i>Kerusakan
      </a>
      <a href="../booking_cards.php" class="nav-tab">
        <i class="fas fa-home me-1"></i>Front End
      </a>
    </div>
    <div class="nav-user-area">
      <div class="user-info-pill">
        <div class="user-avatar" style="background:linear-gradient(135deg,#ef4444,#f97316)">A</div>
        <div class="user-meta">
          <span class="user-name">Admin</span>
          <span class="user-role-badge role-admin">ADMIN</span>
        </div>
        <a href="../logout.php" class="logout-btn" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
      </div>
    </div>
  </div>
</nav>

<div class="dark-hero" style="padding:1.5rem 0">
  <div class="dark-hero-inner">
    <div class="hero-text">
      <h1>🛡️ Admin Dashboard</h1>
      <p>Kelola booking laboratorium dan laporan kerusakan</p>
    </div>
  </div>
</div>

<div class="dark-main">

  <?php if($flash): ?>
  <div class="dark-alert alert-s mb-3">
    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($flash) ?>
    <button class="alert-close" onclick="this.parentElement.remove()">×</button>
  </div>
  <?php endif; ?>

  <!-- STATS -->
  <div class="admin-stats-row">
    <div class="admin-stat-card" style="border-color:#6366f1">
      <div class="stat-icon" style="background:linear-gradient(135deg,#6366f1,#a855f7)"><i class="fas fa-list"></i></div>
      <div class="stat-info"><div class="stat-num"><?= $total ?></div><div class="stat-lbl">Total Booking</div></div>
    </div>
    <div class="admin-stat-card" style="border-color:#f59e0b">
      <div class="stat-icon" style="background:linear-gradient(135deg,#f59e0b,#ef4444)"><i class="fas fa-hourglass-half"></i></div>
      <div class="stat-info"><div class="stat-num"><?= $pending ?></div><div class="stat-lbl">Menunggu</div></div>
    </div>
    <div class="admin-stat-card" style="border-color:#10b981">
      <div class="stat-icon" style="background:linear-gradient(135deg,#10b981,#06b6d4)"><i class="fas fa-check-circle"></i></div>
      <div class="stat-info"><div class="stat-num"><?= $approved ?></div><div class="stat-lbl">Disetujui</div></div>
    </div>
    <div class="admin-stat-card" style="border-color:#ef4444">
      <div class="stat-icon" style="background:linear-gradient(135deg,#ef4444,#f97316)"><i class="fas fa-times-circle"></i></div>
      <div class="stat-info"><div class="stat-num"><?= $rejected ?></div><div class="stat-lbl">Ditolak</div></div>
    </div>
  </div>

  <!-- BOOKINGS TAB -->
  <div id="tab-bookings" class="admin-tab-panel active">
    <div class="section-header">
      <h2><i class="fas fa-calendar-check me-2"></i>Manajemen Booking</h2>
      <div class="filter-pills">
        <a href="?status=all" class="filter-pill <?= $filter==='all'?'active':'' ?>">Semua</a>
        <a href="?status=pending" class="filter-pill <?= $filter==='pending'?'active':'' ?>">Pending</a>
        <a href="?status=approved" class="filter-pill <?= $filter==='approved'?'active':'' ?>">Disetujui</a>
        <a href="?status=rejected" class="filter-pill <?= $filter==='rejected'?'active':'' ?>">Ditolak</a>
      </div>
    </div>

    <div class="dark-table-wrap">
      <table class="dark-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Lab</th>
            <th>Peminjam</th>
            <th>Peran</th>
            <th>Keperluan</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($bk)): ?>
          <tr><td colspan="9" style="text-align:center;color:var(--text-dark-muted);padding:2rem">Tidak ada data</td></tr>
          <?php endif; ?>
          <?php foreach($bk as $idx => $b): ?>
          <tr>
            <td><?= $idx+1 ?></td>
            <td><strong><?= htmlspecialchars($b['lab_name']) ?></strong></td>
            <td>
              <div><?= htmlspecialchars($b['name']) ?></div>
              <small style="color:var(--text-dark-muted)"><?= htmlspecialchars($b['email'] ?? '') ?></small>
            </td>
            <td><span class="user-role-badge role-<?= $b['role'] ?>"><?= strtoupper($b['role'] ?? 'siswa') ?></span></td>
            <td><?= htmlspecialchars($b['purpose'] ?? '-') ?></td>
            <td><?= date('d M Y', strtotime($b['date'])) ?></td>
            <td><?= substr($b['start_time'],0,5) ?> – <?= substr($b['end_time'],0,5) ?></td>
            <td><span class="status-badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
            <td>
              <?php if($b['status']==='pending'): ?>
              <div class="action-btns">
                <a href="book_action.php?action=approve&id=<?= $b['id'] ?>" class="action-btn approve-btn" title="Setujui">
                  <i class="fas fa-check"></i> Setujui
                </a>
                <a href="book_action.php?action=reject&id=<?= $b['id'] ?>" class="action-btn reject-btn" title="Tolak"
                   onclick="return confirm('Yakin ingin menolak booking ini?')">
                  <i class="fas fa-times"></i> Tolak
                </a>
              </div>
              <?php else: ?>
              <span style="color:var(--text-dark-muted)">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- DAMAGE REPORTS TAB -->
  <div id="tab-damages" class="admin-tab-panel">
    <div class="section-header">
      <h2><i class="fas fa-tools me-2"></i>Laporan Kerusakan</h2>
    </div>
    <div class="dark-table-wrap">
      <table class="dark-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Pelapor</th>
            <th>No. Komputer</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($dr)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--text-dark-muted);padding:2rem">Tidak ada laporan kerusakan</td></tr>
          <?php endif; ?>
          <?php foreach($dr as $idx => $r): ?>
          <tr>
            <td><?= $idx+1 ?></td>
            <td><?= htmlspecialchars($r['reporter_name']) ?></td>
            <td><?= htmlspecialchars($r['computer_number']) ?></td>
            <td><?= htmlspecialchars(substr($r['description'],0,60)).(strlen($r['description'])>60?'...':'') ?></td>
            <td><?= date('d M Y', strtotime($r['report_date'])) ?></td>
            <td><span class="status-badge <?= $r['status']==='Selesai'?'status-approved':($r['status']==='Diperbaiki'?'status-pending':'status-pending') ?>"><?= $r['status'] ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div><!-- /.dark-main -->

<script>
function showAdminTab(name, el) {
  event.preventDefault();
  document.querySelectorAll('.admin-tab-panel').forEach(p => p.classList.remove('active'));
  document.getElementById('tab-' + name).classList.add('active');
  document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}
</script>
</body>
</html>
