<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../logs/activity_logs.php';

// SECURITY: Strictly Super Admin Only
checkRole(['super_admin']); 

if ($_SESSION['role'] !== 'super_admin') {
    header("Location: admin_dashboard.php");
    exit();
}

// --- 1. PAGINATION SETTINGS ---
$limit = 10; // Bilang ng logs bawat page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- 2. COUNT TOTAL LOGS ---
$total_stmt = $pdo->query("SELECT COUNT(*) FROM activity_logs");
$total_rows = $total_stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

// --- 3. FETCH LOGS FOR CURRENT PAGE ---
// Gumamit ng bindValue para sa LIMIT at OFFSET dahil minsan ayaw ng PDO ng direct variable sa SQL
$stmt = $pdo->prepare("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Feed | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-gray: #757575;
            --nike-border: #e5e5e5;
            --nike-bg: #f5f5f5;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); }

        .main-content { 
            margin-left: 260px; 
            padding: 50px; 
        }

        /* HEADER */
        .page-header {
            margin-bottom: 40px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 20px;
        }

        .page-header h1 { 
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase; 
            font-size: 2.8rem; 
            letter-spacing: -2px;
            font-style: italic;
            line-height: 1;
        }

        .page-header .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            color: var(--nike-orange);
        }

        .dot {
            height: 8px;
            width: 8px;
            background-color: var(--nike-orange);
            border-radius: 50%;
            display: inline-block;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0.3; }
            100% { opacity: 1; }
        }

        /* LOGS TABLE */
        .logs-container {
            width: 100%;
            background: var(--nike-white);
            margin-bottom: 30px;
        }

        table { width: 100%; border-collapse: collapse; }

        th {
            background: var(--nike-black);
            color: var(--nike-white);
            padding: 15px;
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid var(--nike-border);
            font-size: 0.9rem;
            vertical-align: top;
        }

        tr:hover { background: var(--nike-bg); }

        .timestamp {
            color: var(--nike-gray);
            font-weight: 600;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .user-tag {
            font-weight: 800;
            display: block;
        }

        .action-badge {
            display: inline-block;
            background: var(--nike-black);
            color: var(--nike-white);
            padding: 4px 12px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .details-text {
            color: #444;
            line-height: 1.4;
        }

        /* --- PAGINATION STYLING --- */
        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid var(--nike-border);
        }

        .page-info {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--nike-gray);
            text-transform: uppercase;
        }

        .pagination-buttons {
            display: flex;
            gap: 5px;
        }

        .pagination-buttons a {
            padding: 8px 15px;
            border: 2px solid var(--nike-black);
            text-decoration: none;
            color: var(--nike-black);
            font-weight: 800;
            font-size: 0.75rem;
            transition: 0.2s;
        }

        .pagination-buttons a.active {
            background: var(--nike-black);
            color: var(--nike-white);
        }

        .pagination-buttons a:hover:not(.active):not(.disabled) {
            background: var(--nike-orange);
            border-color: var(--nike-orange);
            color: white;
        }

        .pagination-buttons a.disabled {
            border-color: var(--nike-border);
            color: var(--nike-gray);
            pointer-events: none;
            cursor: default;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .page-header h1 { font-size: 2rem; }
            .pagination-wrapper { flex-direction: column; gap: 20px; }
        }
    </style>
</head>
<body>

    <?php include '../includes/superadmin_sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1>Activity Feed</h1>
            <div class="status-indicator">
                <span class="dot"></span> Live System Monitoring
            </div>
        </div>

        <div class="logs-container">
            <table>
                <thead>
                    <tr>
                        <th>Time & Date</th>
                        <th>User Account</th>
                        <th>Event Type</th>
                        <th>Activity Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="timestamp">
                                <?php echo date('M d, Y', strtotime($log['created_at'])); ?><br>
                                <span style="color:var(--nike-black)"><?php echo date('h:i A', strtotime($log['created_at'])); ?></span>
                            </td>
                            <td>
                                <span class="user-tag"><?php echo htmlspecialchars($log['user_name']); ?></span>
                                <span style="font-size: 10px; color: var(--nike-gray);">LOG ID: #<?php echo $log['id']; ?></span>
                            </td>
                            <td>
                                <span class="action-badge"><?php echo htmlspecialchars($log['action']); ?></span>
                            </td>
                            <td class="details-text">
                                <?php echo htmlspecialchars($log['details']); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 100px; color: var(--nike-gray);">
                                <p style="font-weight: 800; text-transform: uppercase; font-style: italic;">No records found in the database.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pagination-wrapper">
            <div class="page-info">
                Showing Page <?php echo $page; ?> of <?php echo $total_pages; ?>
            </div>
            
            <div class="pagination-buttons">
                <a href="?page=<?php echo $page - 1; ?>" class="<?php echo ($page <= 1) ? 'disabled' : ''; ?>">PREV</a>

                <?php 
                // Simple logic to show only a few page numbers if too many
                for ($i = 1; $i <= $total_pages; $i++): 
                ?>
                    <a href="?page=<?php echo $i; ?>" class="<?php echo ($page == $i) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <a href="?page=<?php echo $page + 1; ?>" class="<?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">NEXT</a>
            </div>
        </div>
        <?php endif; ?>

    </main>

</body>
</html>