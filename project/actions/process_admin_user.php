<?php
require '../config/auth_check.php';
require '../config/db.php';

session_start();
checkRole(['admin']); 

$user_name = isset($_SESSION['full_name']) 
    ? $_SESSION['full_name'] 
    : $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'];

    if ($action === 'add_user') {

        $fname = htmlspecialchars($_POST['first_name']);
        $lname = htmlspecialchars($_POST['last_name']);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("
            INSERT INTO users (first_name, last_name, email, password, role) 
            VALUES (?, ?, ?, ?, 'regular')
        ");
        $stmt->execute([$fname, $lname, $email, $pass]);

        $log = $pdo->prepare("
            INSERT INTO activity_logs (user_name, action, details)
            VALUES (?, 'Add User', ?)
        ");
        $log->execute([$user_name, "Added new user: $fname $lname"]);

        header("Location: ../admin/admin_users.php?msg=UserAdded");
        exit;
    }

    if ($action === 'reset_pass') {

        $user_id = $_POST['user_id'];
        $new_pass = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("
            UPDATE users 
            SET password = ? 
            WHERE id = ? AND role = 'regular'
        ");
        $stmt->execute([$new_pass, $user_id]);

        $log = $pdo->prepare("
            INSERT INTO activity_logs (user_name, action, details)
            VALUES (?, 'Reset Password', ?)
        ");
        $log->execute([$user_name, "Reset password for user ID: $user_id"]);

        header("Location: ../admin/admin_users.php?msg=PasswordReset");
        exit;
    }
}

if (isset($_GET['action'])) {

    $action = $_GET['action'];
    $user_id = $_GET['id'];

    if ($action === 'archive') {

        $getUser = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $getUser->execute([$user_id]);
        $user = $getUser->fetch();

        $fullName = $user['first_name'] . ' ' . $user['last_name'];

        $stmt = $pdo->prepare("
            UPDATE users 
            SET is_archived = 1, archived_at = NOW() 
            WHERE id = ? AND role = 'regular'
        ");
        $stmt->execute([$user_id]);

        $log = $pdo->prepare("
            INSERT INTO activity_logs (user_name, action, details)
            VALUES (?, 'Archive User', ?)
        ");
        $log->execute([$user_name, "Archived user: $fullName"]);

        header("Location: ../admin/admin_users.php?msg=UserArchived");
        exit;
    }

    if ($action === 'restore') {

        $getUser = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
        $getUser->execute([$user_id]);
        $user = $getUser->fetch();

        $fullName = $user['first_name'] . ' ' . $user['last_name'];

        $stmt = $pdo->prepare("
            UPDATE users 
            SET is_archived = 0, archived_at = NULL 
            WHERE id = ? AND role = 'regular'
        ");
        $stmt->execute([$user_id]);

        $log = $pdo->prepare("
            INSERT INTO activity_logs (user_name, action, details)
            VALUES (?, 'Restore User', ?)
        ");
        $log->execute([$user_name, "Restored user: $fullName"]);

        header("Location: ../admin/admin_archived_users.php?msg=UserRestored");
        exit;
    }
}