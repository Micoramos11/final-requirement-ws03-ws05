<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['super_admin']);

// Data fetching remains the same
$active_admin_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_archived = 0")->fetchColumn();
$archived_admin_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_archived = 1")->fetchColumn();
$total_activities = $pdo->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-gray: #757575;
            --nike-border: #e5e5e5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        
        body { background: var(--nike-white); color: var(--nike-black); }

        .main-content { 
            margin-left: 260px; 
            padding: 50px; 
            transition: all 0.3s ease;
        }

        /* HEADER */
        .topbar { 
            margin-bottom: 50px;
            border-bottom: 4px solid var(--nike-black);
            padding-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .topbar h1 {
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            font-size: 3.5rem;
            letter-spacing: -3px;
            line-height: 0.8;
            font-style: italic;
        }

        .status-pill {
            background: var(--nike-orange);
            color: white;
            padding: 5px 15px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* CARD SYSTEM */
        .card-container { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 2px; /* Thin line gap */
            background: var(--nike-black); /* Thin border effect between cards */
            border: 2px solid var(--nike-black);
            margin-bottom: 40px;
        }

        .card { 
            background: var(--nike-white);
            padding: 40px 30px; 
            text-align: left;
            transition: 0.3s;
        }

        .card:hover {
            background: var(--nike-black);
            color: var(--nike-white);
        }

        .card h2 { 
            font-family: 'Archivo Black', sans-serif;
            font-size: 4rem; 
            line-height: 1;
            margin-bottom: 10px;
            letter-spacing: -2px;
        }

        .card p {
            text-transform: uppercase;
            font-weight: 900;
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: var(--nike-gray);
        }

        .card:hover p { color: var(--nike-orange); }

        /* WELCOME BOX */
        .welcome-box { 
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 60px;
            border-top: 1px solid var(--nike-border);
            padding-top: 40px;
        }

        .welcome-box h3 {
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            font-size: 1.5rem;
            margin-bottom: 15px;
            font-style: italic;
        }

        .welcome-box p {
            font-size: 1rem;
            line-height: 1.6;
            color: #444;
        }

        .action-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--nike-black);
            font-weight: 900;
            text-transform: uppercase;
            text-decoration: none;
            border-bottom: 3px solid var(--nike-orange);
            padding-bottom: 5px;
            font-size: 0.9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .card-container { grid-template-columns: 1fr; }
            .welcome-box { grid-template-columns: 1fr; }
            .topbar h1 { font-size: 2.5rem; }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 25px; }
        }
    </style>
</head>
<body>

    <?php include '../includes/superadmin_sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div>
                <span style="font-weight: 900; text-transform: uppercase; font-size: 12px; color: var(--nike-orange);">Command Center</span>
                <h1>HEADQUARTERS</h1>
            </div>
            <div class="status-pill">Elite Access</div>
        </div>

        <div class="card-container">
            <div class="card">
                <p>Active Roster</p>
                <h2><?php echo $active_admin_count; ?></h2>
                <span style="font-size: 10px; font-weight: bold;">ADMINISTRATORS ONLINE</span>
            </div>

            <div class="card">
                <p>The Vault</p>
                <h2><?php echo $archived_admin_count; ?></h2>
                <span style="font-size: 10px; font-weight: bold;">ARCHIVED ACCOUNTS</span>
            </div>

            <div class="card">
                <p>System Logs</p>
                <h2><?php echo $total_activities; ?></h2>
                <span style="font-size: 10px; font-weight: bold;">TOTAL EVENTS TRACKED</span>
            </div>
        </div>

        <div class="welcome-box">
            <div>
                <h3>System Operations</h3>
                <p>You are managing the core layer of <strong>Luxe Stride</strong>. From this terminal, you control administrative access, security protocols, and system-wide audit trails. Every action is logged for accountability.</p>
                <a href="superadmin_activitylogs.php" class="action-link">Review Audit Trail →</a>
            </div>
            <div style="background: var(--nike-light-gray); padding: 30px; border-left: 5px solid var(--nike-black);">
                <h4 style="text-transform: uppercase; font-weight: 900; margin-bottom: 10px;">Security Tip</h4>
                <p style="font-size: 0.85rem; color: var(--nike-gray);">Regularly audit the admin roster. Archive accounts that are no longer in use to maintain system integrity and prevent unauthorized entries.</p>
            </div>
        </div>
    </main>

</body>
</html>