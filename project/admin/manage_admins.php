<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../includes/functions.php';
checkRole(['super_admin']);

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['full_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actionType = $_POST['action'];

    if ($actionType === 'add_admin') {
        $first = $_POST['first_name'];
        $last = $_POST['last_name'];
        $email = $_POST['email'];
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, 'admin')";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$first, $last, $email, $pass])) {
            logActivity($pdo, $user_id, $user_name, "Add Admin", "Created: $first $last");
            header("Location: ../superadmin/super_admin_manage.php?msg=AdminAdded");
            exit();
        }
    }

    if ($actionType === 'reset_password') {
        $target_id = $_POST['user_id'];
        $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$new_pass, $target_id])) {
            $stmtName = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
            $stmtName->execute([$target_id]);
            $target = $stmtName->fetch();
            $target_name = $target['first_name'] . " " . $target['last_name'];

            logActivity($pdo, $user_id, $user_name, "Reset Password", "Reset for: $target_name");
            header("Location: ../superadmin/super_admin_manage.php?msg=PasswordUpdated");
            exit();
        }
    }

    if ($actionType === 'archive') {
        $target_id = $_POST['id']; 
        $sql = "UPDATE users SET is_archived = 1 WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$target_id])) {
            $stmtName = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
            $stmtName->execute([$target_id]);
            $target = $stmtName->fetch();
            $target_name = $target['first_name'] . " " . $target['last_name'];

            logActivity($pdo, $user_id, $user_name, "Archive Admin", "Archived: $target_name");
            header("Location: ../superadmin/super_admin_manage.php?msg=Archived");
            exit();
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'restore') {
    $target_id = $_GET['id'];
    
    $stmtName = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
    $stmtName->execute([$target_id]);
    $target = $stmtName->fetch();
    
    if ($target) {
        $target_name = $target['first_name'] . " " . $target['last_name'];

        $sql = "UPDATE users SET is_archived = 0 WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$target_id])) {
            logActivity($pdo, $user_id, $user_name, "Restore Admin", "Reactivated: $target_name");
            
            header("Location: ../superadmin/super_admin_archived.php?msg=Restored");
            exit();
        }
    }
}