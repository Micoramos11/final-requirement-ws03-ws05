<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../logs/activity_logs.php'; 

checkRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['user_name'] ?? 'Admin'; 

    if ($action === 'add_item') {
        $name     = htmlspecialchars($_POST['item_name']);
        $cat      = $_POST['category'];
        $price    = $_POST['price'];
        $stock    = $_POST['stock'];
        $added_by = $_SESSION['user_id'];
        
        $hashed_id = bin2hex(random_bytes(16));

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $file_name = $_FILES['photo']['name'];
            $file_tmp  = $_FILES['photo']['tmp_name'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed   = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($file_ext, $allowed)) {
                if (!is_dir('../uploads')) {
                    mkdir('../uploads', 0755, true);
                }

                $new_file_name = uniqid('shoe_', true) . '.' . $file_ext;
                $destination = '../uploads/' . $new_file_name;

                if (move_uploaded_file($file_tmp, $destination)) {
                    $sql = "INSERT INTO products (hashed_id, item_name, category, price, stock, photo, status, added_by) 
                            VALUES (?, ?, ?, ?, ?, ?, 'approved', ?)";
                    $stmt = $pdo->prepare($sql);

                    if ($stmt->execute([$hashed_id, $name, $cat, $price, $stock, $new_file_name, $added_by])) {
                        
                        $log_details = "Admin released new gear: $name (Price: ₱" . number_format($price, 2) . ", Stock: $stock)";
                        logActivity($pdo, $user_id, $user_name, "ADD_NEW_GEAR", $log_details);

                        header("Location: ../admin/admin_dashboard.php?success=ItemAdded");
                        exit;
                    } else {
                        echo "Error: Could not save product to database.";
                    }
                } else {
                    echo "Error: Failed to move uploaded photo.";
                }
            } else {
                echo "Error: Invalid file type. Only JPG, PNG, GIF allowed.";
            }
        } else {
            echo "Error: Please upload a photo.";
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'archive' && isset($_GET['hid'])) {
    $hid = $_GET['hid'];
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['user_name'] ?? 'Admin';

    $stmt_get = $pdo->prepare("SELECT item_name FROM products WHERE hashed_id = ? OR id = ?");
    $stmt_get->execute([$hid, $hid]);
    $item = $stmt_get->fetch();
    $item_name = $item['item_name'] ?? 'Unknown Item';

    $stmt = $pdo->prepare("UPDATE products SET status = 'archived' WHERE hashed_id = ? OR id = ?");
    
    if ($stmt->execute([$hid, $hid])) {
        
        $log_details = "Admin archived/hidden gear: $item_name (ID: " . substr($hid, 0, 8) . "...)";
        logActivity($pdo, $user_id, $user_name, "ARCHIVE_GEAR", $log_details);

        header("Location: ../admin/admin_dashboard.php?success=ItemArchived");
        exit;
    }
}
?>