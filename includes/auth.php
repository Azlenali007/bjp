<?php
/**
 * Admin Authentication Check
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_admin_login() {
    if (!isset($_SESSION['admin_id']) || empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function get_current_admin() {
    global $pdo;
    if (!isset($_SESSION['admin_id'])) {
        return null;
    }
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}
?>
