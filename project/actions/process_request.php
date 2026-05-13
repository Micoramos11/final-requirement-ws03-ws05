<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../logs/activity_logs.php';

checkRole(['regular']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $user_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Unknown User';
    
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $status = 'pending';

    $photo = "";
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $photo = time() . '_' . $_FILES['photo']['name'];
        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0777, true);
        }
        move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $photo);
    }

    try {
        $sql = "INSERT INTO products (user_id, item_name, category, price, stock, photo, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $item_name, $category, $price, $stock, $photo, $status]);

        $action = "SUBMIT_REQUEST";
        $details = "Submitted a new product request: " . $item_name . " (Price: ₱" . number_format($price, 2) . ")";
        
        logActivity($pdo, $user_id, $user_name, $action, $details);

        header("Location: ../user/regular_dashboard.php?success=1");
        exit();

    } catch (PDOException $e) {
        die("Error submitting request: " . $e->getMessage());
    }
} else {
    header("Location: ../actions/request_item.php");
    exit();
}