<?php


require '../config/db.php';

/**
 * Log an activity into activity_logs table
 *
 * @param PDO $pdo - Database connection
 * @param int $user_id - ID of the user performing the action
 * @param string $user_name - Name of the user performing the action
 * @param string $action - Short description of the action
 * @param string|null $details - Optional detailed information
 */
function logActivity($pdo, $user_id, $user_name, $action, $details = null) {
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, user_name, action, details) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $user_name, $action, $details]);
}
?>


