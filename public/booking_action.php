<?php
ob_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: booking_cards.php');
    exit;
}

$lab_id     = intval($_POST['lab_id'] ?? 0);
$date       = trim($_POST['date'] ?? '');
$start_time = trim($_POST['start_time'] ?? '');
$end_time   = trim($_POST['end_time'] ?? '');
$purpose    = trim($_POST['purpose'] ?? '');
$class      = trim($_POST['class'] ?? '');

$user_id  = $_SESSION['user_id'];
$name     = $_SESSION['name'];
$role     = $_SESSION['role'];

// Validasi field
if (!$lab_id || !$date || !$start_time || !$end_time || !$purpose) {
    $_SESSION['booking_error'] = "Semua field wajib diisi.";
    ob_end_clean();
    header('Location: booking_cards.php');
    exit;
}

if ($start_time >= $end_time) {
    $_SESSION['booking_error'] = "Jam selesai harus lebih besar dari jam mulai.";
    ob_end_clean();
    header('Location: booking_cards.php');
    exit;
}

// Dapatkan nama lab
$lab_stmt = $mysqli->prepare("SELECT name FROM labs WHERE id = ?");
$lab_stmt->bind_param('i', $lab_id);
$lab_stmt->execute();
$lab_res = $lab_stmt->get_result()->fetch_assoc();
$lab_stmt->close();

if (!$lab_res) {
    $_SESSION['booking_error'] = "Lab tidak ditemukan.";
    ob_end_clean();
    header('Location: booking_cards.php');
    exit;
}
$lab_name = $lab_res['name'];

// Cek konflik jadwal
$conflict = $mysqli->prepare("
    SELECT id FROM bookings_node 
    WHERE lab_id = ? AND date = ? AND status != 'rejected'
    AND (
        (start_time < ? AND end_time > ?)
    )
");
$conflict->bind_param('isss', $lab_id, $date, $end_time, $start_time);
$conflict->execute();
$conflict->store_result();

if ($conflict->num_rows > 0) {
    $conflict->close();
    $_SESSION['booking_error'] = "Jadwal bentrok! Lab sudah dibooking pada waktu tersebut.";
    ob_end_clean();
    header('Location: booking_cards.php');
    exit;
}
$conflict->close();

// Tentukan status berdasarkan role
$status = ($role === 'siswa') ? 'pending' : 'approved';

// Insert booking
$stmt = $mysqli->prepare("
    INSERT INTO bookings_node (lab_id, user_id, lab_name, name, role, class, purpose, date, start_time, end_time, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param('iisssssssss', $lab_id, $user_id, $lab_name, $name, $role, $class, $purpose, $date, $start_time, $end_time, $status);

if ($stmt->execute()) {
    if ($status === 'pending') {
        $_SESSION['booking_success'] = "Booking berhasil dikirim! Menunggu persetujuan admin.";
    } else {
        $_SESSION['booking_success'] = "Booking berhasil! Lab sudah langsung disetujui.";
    }
} else {
    $_SESSION['booking_error'] = "Gagal menyimpan booking: " . $stmt->error;
}
$stmt->close();

ob_end_clean();
header('Location: booking_cards.php');
exit;
