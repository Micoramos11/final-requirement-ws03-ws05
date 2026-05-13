<?php
// functions.php
function logActivity($pdo, $user_id, $user_name, $action, $details = "") {
    $sql = "INSERT INTO activity_logs (user_id, user_name, action, details) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $user_name, $action, $details]);
}
?>