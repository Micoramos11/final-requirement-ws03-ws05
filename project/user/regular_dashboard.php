<?php
require '../config/auth_check.php';
require '../config/db.php';

checkRole(['regular']); 


$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM products WHERE status = 'approved'";

if ($search != '') {
    $query .= " AND (item_name LIKE ? OR category LIKE ?)";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->prepare($query);
    $stmt->execute();
}

$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storefront | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800;900&family=Roboto+Mono&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-white: #ffffff;
            --nike-orange: #ff6b00;
            --nike-gray: #f5f5f5;
            --sidebar-width: 280px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); overflow-x: hidden; }

        /* NAVIGATION BAR */
        .navbar {
            background: var(--nike-white);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-left { display: flex; align-items: center; gap: 20px; }

        .logo { 
            font-family: 'Archivo Black', sans-serif; 
            font-size: 1.3rem; 
            text-transform: uppercase; 
            font-style: italic;
            text-decoration: none;
            color: var(--nike-black);
            letter-spacing: -1px;
        }
        .logo span { color: var(--nike-orange); }

        /* HAMBURGER CUSTOM */
        .hamburger {
            cursor: pointer;
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 5px;
            transition: 0.3s;
        }
        .hamburger span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--nike-black);
            transition: 0.3s;
        }
        .hamburger:hover span { background: var(--nike-orange); }

        /* SIDEBAR (Admin Style) */
        .sidebar {
            position: fixed;
            top: 0;
            left: calc(var(--sidebar-width) * -1); /* Hidden to the left */
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--nike-black); /* Dark theme like Admin */
            color: white;
            z-index: 2000;
            transition: 0.4s cubic-bezier(0.77, 0, 0.175, 1);
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar.active { left: 0; }

        .sidebar-header {
            padding: 0 15px 30px;
            border-bottom: 1px solid #333;
            margin-bottom: 30px;
        }

        .sidebar-menu { list-style: none; flex-grow: 1; }

        .sidebar-menu li { margin-bottom: 8px; }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            text-decoration: none;
            color: #888;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            border-radius: 4px;
        }

        .sidebar-menu a i { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.05);
            color: var(--nike-white);
        }

        .sidebar-menu a:hover i { color: var(--nike-orange); }

        .logout-section {
            padding-top: 20px;
            border-top: 1px solid #333;
        }

        .logout-link {
            color: #ff4d4d !important;
        }

        /* OVERLAY */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(3px);
            z-index: 1500;
            display: none;
            opacity: 0;
            transition: 0.3s;
        }
        .sidebar-overlay.active { display: block; opacity: 1; }

        /* MAIN CONTENT AREA */
        .container { max-width: 1300px; margin: 40px auto; padding: 0 5%; transition: 0.4s; }

        .welcome-header h1 { font-family: 'Archivo Black', sans-serif; font-size: 3rem; text-transform: uppercase; line-height: 0.9; letter-spacing: -2px; margin-bottom: 10px; }

        /* SEARCH & TABLE (Maintained from your design) */
        .search-container { display: flex; border-bottom: 2px solid var(--nike-black); padding: 10px 0; margin: 40px 0 60px; }
        .search-container input { flex: 1; border: none; font-size: 1.2rem; font-weight: 600; outline: none; text-transform: uppercase; }
        .search-container button { background: transparent; border: none; font-weight: 900; cursor: pointer; text-transform: uppercase; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 20px 10px; font-size: 10px; font-weight: 800; text-transform: uppercase; color: #888; border-bottom: 1px solid #eee; }
        td { padding: 25px 10px; border-bottom: 1px solid #eee; transition: 0.3s; }
        tr:hover td { background: var(--nike-gray); }

        .shoe-img { width: 100px; height: 100px; object-fit: contain; mix-blend-mode: multiply; }
        .shoe-name { font-family: 'Archivo Black', sans-serif; font-size: 1.1rem; text-transform: uppercase; font-style: italic; }
        .category-tag { font-size: 9px; font-weight: 800; background: #000; color: #fff; padding: 3px 8px; display: inline-block; }
        .price-text { font-size: 1.1rem; font-weight: 900; font-family: 'Roboto Mono'; }
        
        .status-pill { font-size: 9px; font-weight: 900; color: var(--nike-orange); display: flex; align-items: center; gap: 5px; text-transform: uppercase; }
        .status-pill::before { content: ""; width: 6px; height: 6px; background: var(--nike-orange); border-radius: 50%; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .table-card { animation: fadeInUp 0.6s ease; }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="overlay"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="logo" style="color: white;">THEVAULT<span>HUB</span>.</a>
            <p style="font-size: 9px; color: #555; margin-top: 5px; font-weight: 800; letter-spacing: 1px;">USER PANEL V.2</p>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="../user/regular_dashboard.php" class="active">
                    <i class="fa-solid fa-house"></i> Shop All Gear
                </a>
            </li>
            <li>
                <a href="../user/request_item.php">
                    <i class="fa-solid fa-plus-square"></i> Submit Request
                </a>
            </li>
            <li>
                <a href="../user/my_requests.php">
                    <i class="fa-solid fa-clock-rotate-left"></i> Request Status
                </a>
            </li>
           
        </ul>

        <div class="logout-section">
            <a href="../auth/logout.php" class="sidebar-menu logout-link">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </aside>

    <nav class="navbar">
        <div class="nav-left">
            <div class="hamburger" id="hamburger-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <a href="../user/regular_dashboard.php" class="logo">THEVAULT<span>HUB</span>.</a>
        </div>
        
        <div style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
            <?php echo date('D, M j, Y'); ?>
        </div>
    </nav>

    <div class="container" id="main-container">
        <div class="welcome-header">
            <p style="color: var(--nike-orange); font-weight: 900; font-size: 12px; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 5px;">Member Access</p>
            <h1>WELCOME BACK, <?php echo explode(' ', htmlspecialchars($_SESSION['full_name'] ?? 'Athlete'))[0]; ?>.</h1>
        </div>

       
<form method="GET" action="regular_dashboard.php" class="search-container">
    <input type="text" name="search" placeholder="Search by model or category..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
</form>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Gear</th>
                        <th>Model Name</th>
                        <th>Category</th>
                        <th>MSRP</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($items) > 0): ?>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td width="120">
                                <?php if (!empty($item['photo']) && file_exists('../uploads/' . $item['photo'])): ?>
                                    <img src="../uploads/<?php echo htmlspecialchars($item['photo']); ?>" class="shoe-img" alt="Shoe">
                                <?php else: ?>
                                    <div style="width:80px; height:80px; background:#f5f5f5; display:flex; align-items:center; justify-content:center; font-size:9px; font-weight:900; color:#ccc;">NO_IMG</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="shoe-name"><?php echo htmlspecialchars($item['item_name']); ?></div>
                                <div style="font-size: 10px; color: #888; font-family: 'Roboto Mono';">SE-<?php echo str_pad($item['id'], 5, '0', STR_PAD_LEFT); ?></div>
                            </td>
                            <td><span class="category-tag"><?php echo htmlspecialchars($item['category']); ?></span></td>
                            <td><span class="price-text">₱<?php echo number_format($item['price'], 2); ?></span></td>
                            <td><span class="status-pill">In Stock</span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 100px; color: #ccc; font-weight: 800; text-transform: uppercase;">
                                No equipment found in the vault.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const hamburger = document.getElementById('hamburger-menu');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function toggleMenu() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            
            if(sidebar.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        }

        hamburger.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);
    </script>

</body>
</html>