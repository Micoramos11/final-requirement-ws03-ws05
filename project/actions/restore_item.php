<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../logs/activity_logs.php';

checkRole(['admin']);

if (isset($_GET['hid'])) {
    $hid = $_GET['hid'];
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['user_name'] ?? 'Admin';

    $stmt_get = $pdo->prepare("SELECT item_name FROM products WHERE hashed_id = ?");
    $stmt_get->execute([$hid]);
    $item = $stmt_get->fetch();
    $item_name = $item['item_name'] ?? 'Unknown Gear';

    $stmt = $pdo->prepare("UPDATE products SET status = 'approved' WHERE hashed_id = ?");
    
    if ($stmt->execute([$hid])) {
        
        $log_details = "Admin reactivated gear: $item_name (Hashed ID: " . substr($hid, 0, 8) . "...)";
        logActivity($pdo, $user_id, $user_name, "RESTORE_GEAR", $log_details);

        header("Location: ../admin/admin_all_products.php?success=ItemRestored");
        exit;
    } else {
        echo "Error: Could not restore item.";
    }
} else {
    header("Location: ../admin/admin_archived_items.php");
    exit;
}
?>