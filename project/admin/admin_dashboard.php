<?php
require '../config/auth_check.php';
require '../config/db.php';

checkRole(['admin']);

// Fetch counts for cards
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'approved'")->fetchColumn();
$pendingProducts = $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'pending'")->fetchColumn();
$archivedProducts = $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'archived'")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'regular' AND is_archived = 0")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-gray: #f5f5f5;
            --nike-border: #e5e5e5;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--nike-white);
            color: var(--nike-black);
        }

        /* MAIN CONTENT AREA */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            animation: fadeIn 0.6s ease-out;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 40px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 20px;
        }

        .topbar h1 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2.2rem;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -1.5px;
            line-height: 1;
        }

        .topbar p {
            font-size: 13px;
            font-weight: 700;
            color: var(--nike-orange);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* CARD CONTAINER */
        .card-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: var(--nike-white);
            padding: 30px 20px;
            border-radius: 0px; /* Sharp edges for Nike look */
            text-align: left;
            transition: all 0.3s ease;
            border-bottom: 4px solid transparent;
        }

        .card:hover {
            background: var(--nike-black);
            color: var(--nike-white);
            transform: translateY(-5px);
            border-bottom: 4px solid var(--nike-orange);
        }

        .card h2 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 5px;
            line-height: 1;
        }

        .card p {
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            opacity: 0.7;
        }

        /* WELCOME BOX */
        .welcome-box {
            background: var(--nike-white);
            padding: 40px;
            border-left: 8px solid var(--nike-black);
        }

        .welcome-box h3 {
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 15px;
            font-size: 1.2rem;
            letter-spacing: -0.5px;
        }

        .welcome-box p {
            font-size: 15px;
            color: #444;
            line-height: 1.8;
            max-width: 800px;
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .card-container { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .card-container { grid-template-columns: 1fr; }
            .topbar h1 { font-size: 1.8rem; }
        }
    </style>
</head>

<body>

    <?php include '../includes/admin_sidebar.php'; ?>

    <main class="main-content">

        <div class="topbar">
            <div>
                <p>Performance Tracking</p>
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
            </div>
            <div style="text-align: right;">
                <span style="font-size: 10px; font-weight: 900; background: var(--nike-black); color: white; padding: 5px 10px; text-transform: uppercase;">System Online</span>
            </div>
        </div>

        <div class="card-container">
            <div class="card">
                <h2><?php echo $totalProducts; ?></h2>
                <p>Approved Products</p>
            </div>

            <div class="card">
                <h2><?php echo $pendingProducts; ?></h2>
                <p>Pending Requests</p>
            </div>

            <div class="card">
                <h2><?php echo $archivedProducts; ?></h2>
                <p>Archived Items</p>
            </div>

            <div class="card">
                <h2><?php echo $totalUsers; ?></h2>
                <p>Active Users</p>
            </div>
        </div>

        <div class="welcome-box">
            <h3><i class="fas fa-chart-line"></i> Operations Overview</h3>
            <p>
                Manage your store efficiently using the professional tools provided. Track real-time inventory levels, 
                moderate new footwear submissions, and engage with your member community. 
                Keep the stride steady—ensure all pending requests are verified for peak security performance.
            </p>
        </div>

    </main>

</body>
</html>