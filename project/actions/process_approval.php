<?php
require '../config/auth_check.php';
require '../config/db.php';
require_once '../logs/activity_logs.php'; 
checkRole(['admin']);

if (isset($_GET['action'], $_GET['hid'])) {
    $action = $_GET['action'];
    $hid = $_GET['hid'];
    
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'] ?? 'Admin';

    $stmt = $pdo->prepare("SELECT * FROM products WHERE hashed_id = ? OR id = ? LIMIT 1");
    $stmt->execute([$hid, $hid]);
    $item = $stmt->fetch();

    if (!$item) {
        die("Error: Asset [ID: $hid] not found in the database. Please check if the ID exists in the products table.");
    }

    $db_id = $item['id']; 
    $item_name = $item['item_name']; 

    if ($action === 'approve') {
        $update = $pdo->prepare("UPDATE products SET status = 'approved' WHERE id = ?");
        
        if ($update->execute([$db_id])) {
            $log_action = "QC_APPROVE";
            $details = "Admin approved gear: '$item_name' (Product ID: $db_id)";
            logActivity($pdo, $admin_id, $admin_name, $log_action, $details);

            header("Location: ../admin/admin_all_products.php?msg=ITEM APPROVED & ADDED TO INVENTORY");
            exit;
        }

    } elseif ($action === 'reject') {
        $update = $pdo->prepare("UPDATE products SET status = 'rejected' WHERE id = ?");
        
        if ($update->execute([$db_id])) {
            $log_action = "QC_REJECT";
            $details = "Admin rejected gear submission: '$item_name' (Product ID: $db_id)";
            logActivity($pdo, $admin_id, $admin_name, $log_action, $details);

            header("Location: ../admin/admin_approve.php?msg=ITEM REJECTED");
            exit;
        }
    }
} else {
    header("Location: ../admin/admin_approve.php");
    exit;
}