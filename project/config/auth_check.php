<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    require 'db.php'; 
    
    $token = $_COOKIE['remember_me'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = ? AND is_archived = 0");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
        
        session_regenerate_id();
    }
}

function checkRole($allowed_roles = []) {
    if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
        header("Location: ../login.php"); 
        exit;
    }
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: ../login.php");
        exit;
    }
}
?>