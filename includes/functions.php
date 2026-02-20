<?php
require_once __DIR__ . '/db.php';
function find_user_by_email($email) {
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_assoc();
}
function get_labs() {
    global $mysqli;
    $res = $mysqli->query("SELECT * FROM labs");
    return $res->fetch_all(MYSQLI_ASSOC);
}
