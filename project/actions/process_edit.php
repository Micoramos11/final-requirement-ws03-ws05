<?php
require '../config/auth_check.php';
require '../config/db.php';

checkRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hid    = $_POST['hid'];
    $name   = htmlspecialchars($_POST['item_name']);
    $cat    = $_POST['category'];
    $price  = $_POST['price'];
    $stock  = $_POST['stock'];

    $sql = "UPDATE products SET item_name = ?, category = ?, price = ?, stock = ? WHERE hashed_id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $cat, $price, $stock, $hid])) {
        header("Location: ../admin/admin_dashboard.php?msg=ItemUpdated");
    } else {
        echo "Error updating record.";
    }
}
?>