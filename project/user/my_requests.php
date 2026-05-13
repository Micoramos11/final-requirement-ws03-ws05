<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../includes/functions.php';

checkRole(['regular']);
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Requests | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --nike-black: #111; --nike-orange: #ff6b00; }
        body { font-family: 'Inter', sans-serif; background: #fff; margin: 0; }
        .container { max-width: 900px; margin: 60px auto; padding: 0 20px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        h1 { font-family: 'Archivo Black'; text-transform: uppercase; font-style: italic; font-size: 2rem; letter-spacing: -1px; }
        
        .request-card { 
            display: flex; justify-content: space-between; align-items: center;
            padding: 25px; border: 1px solid #eee; margin-bottom: 15px; transition: 0.2s;
        }
        .request-card:hover { border-color: #111; }
        
        .item-info h3 { text-transform: uppercase; font-weight: 900; margin: 0; font-size: 1.1rem; }
        .item-info p { font-size: 11px; color: #888; text-transform: uppercase; margin-top: 5px; font-weight: 700; }
        
        .status-badge {
            padding: 8px 16px; font-size: 10px; font-weight: 900; text-transform: uppercase;
            border-radius: 30px; letter-spacing: 1px;
        }
        .pending { background: #fff3e0; color: #ff6b00; }
        .approved { background: #e8f5e9; color: #2e7d32; }
        .rejected { background: #ffebee; color: #c62828; }
        
        .back-link { text-decoration: none; color: #111; font-weight: 800; font-size: 11px; text-transform: uppercase; border-bottom: 2px solid var(--nike-orange); }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>My Submissions<span style="color:var(--nike-orange);">.</span></h1>
            <a href="regular_dashboard.php" class="back-link">Return to Shop</a>
        </div>

        <?php if ($requests): foreach ($requests as $r): ?>
            <div class="request-card">
                <div class="item-info">
                    <h3><?php echo htmlspecialchars($r['item_name']); ?></h3>
                    <p>Category: <?php echo $r['category']; ?> • Price: ₱<?php echo number_format($r['price'], 2); ?></p>
                </div>
                <div class="status-badge <?php echo $r['status']; ?>">
                    <?php echo $r['status']; ?>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div style="text-align:center; padding: 100px 0;">
                <p style="font-weight:800; color:#ccc;">YOU HAVE NO ACTIVE REQUESTS.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>