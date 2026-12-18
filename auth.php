<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function requireRole($role_id) {
    requireLogin();

    if ((int) $_SESSION['role_id'] !== (int) $role_id) {
        http_response_code(403);
        echo "<h1>Forbidden Action</h1>";
        echo '<a href="dashboard.php">Επιστροφή στο Dashboard</a>';
        exit;
    }
}