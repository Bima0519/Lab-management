<?php
ob_start();
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id     = intval($_GET['id']);
    $action = $_GET['action'];
    if ($action === 'approve') {
        $mysqli->query("UPDATE bookings_node SET status='approved' WHERE id=$id");
        $_SESSION['admin_success'] = "Booking #$id berhasil disetujui.";
    } elseif ($action === 'reject') {
        $mysqli->query("UPDATE bookings_node SET status='rejected' WHERE id=$id");
        $_SESSION['admin_success'] = "Booking #$id berhasil ditolak.";
    }
}

ob_end_clean();
header('Location: dashboard.php');
exit;
