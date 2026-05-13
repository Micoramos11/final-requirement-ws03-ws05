<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['admin']);

// 1. KUNIN ANG SEARCH AT FILTER VALUES
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$cat_filter = isset($_GET['category']) ? $_GET['category'] : '';

// 2. DYNAMIC SQL QUERY
$query = "SELECT * FROM products WHERE status = 'approved'";
$params = [];

if (!empty($search)) {
    $query .= " AND (item_name LIKE ? OR id LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($cat_filter)) {
    $query .= " AND category = ?";
    $params[] = $cat_filter;
}

$query .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// 3. QUICK STATS DATA
$statsStmt = $pdo->query("SELECT SUM(stock) as total_stock, SUM(price * stock) as total_value FROM products WHERE status = 'approved'");
$stats = $statsStmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-border: #eeeeee;
            --sidebar-width: 260px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); overflow-x: hidden; }
        
        .main-content { margin-left: var(--sidebar-width); padding: 60px; animation: fadeIn 0.8s ease-out; }
        
        .header-section { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; border-bottom: 3px solid var(--nike-black); padding-bottom: 25px; }
        .header-section h2 { font-family: 'Archivo Black', sans-serif; font-size: 2.8rem; text-transform: uppercase; font-style: italic; letter-spacing: -1.5px; line-height: 1; }
        .header-section small { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: var(--nike-orange); margin-top: 10px; }

        /* QUICK STATS */
        .stats-grid { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #f9f9f9; padding: 20px; flex: 1; border-left: 4px solid var(--nike-black); }
        .stat-card h4 { font-size: 10px; text-transform: uppercase; color: #888; letter-spacing: 1px; }
        .stat-card p { font-size: 22px; font-weight: 800; font-family: 'Archivo Black'; font-style: italic; }

        /* FILTER BAR - NO BUTTON VERSION */
        .filter-wrapper { background: #f9f9f9; padding: 20px; margin-bottom: 30px; border: 1px solid var(--nike-border); }
        .filter-form { display: flex; gap: 15px; align-items: center; }
        .filter-form input, .filter-form select { 
            padding: 12px 15px; 
            border: 1.5px solid var(--nike-border); 
            font-weight: 600; 
            outline: none;
            transition: 0.3s;
        }
        .filter-form input:focus, .filter-form select:focus { border-color: var(--nike-black); background: #fff; }

        /* TABLE STYLES */
        .table-container { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 15px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: #8d8d8d; border-bottom: 1px solid var(--nike-border); }
        
        tbody tr { border-bottom: 1px solid var(--nike-border); transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); cursor: pointer; }
        tbody tr:hover { background: var(--nike-black); color: var(--nike-white);  }
        
        td { padding: 20px 15px; font-size: 14px; vertical-align: middle; }
        
        .product-info-wrapper { display: flex; align-items: center; gap: 20px; }
        .product-img { width: 70px; height: 70px; object-fit: cover; background: #fff; border: 1px solid #eee; }
        
        .product-name-text { font-weight: 800; text-transform: uppercase; font-size: 15px; display: block; }
        .price-text { font-weight: 800; }
        
        .status-badge { padding: 4px 8px; font-size: 9px; font-weight: 900; text-transform: uppercase; border-radius: 2px; margin-left: 10px; }
        .low-stock { background: #ff4d4d; color: white; }

        .btn-action { text-decoration: none; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; padding: 10px 20px; border: 1px solid var(--nike-black); color: var(--nike-black); transition: 0.3s; display: inline-block; text-align: center; }
        tr:hover .btn-action { border-color: var(--nike-white); color: var(--nike-white); }
        .btn-action:hover { background: var(--nike-orange) !important; border-color: var(--nike-orange) !important; color: white !important; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>

<main class="main-content">
    <div class="header-section">
        <div>
            <h2>Inventory Vault</h2>
            <small>Active Stock Management & Performance</small>
        </div>
        <a href="../admin/admin_add_product.php" class="btn-action" style="background: black; color: white;">+ Release New Pair</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Total Units</h4>
            <p><?php echo number_format($stats['total_stock'] ?? 0); ?></p>
        </div>
        <div class="stat-card">
            <h4>Vault Valuation</h4>
            <p>₱<?php echo number_format($stats['total_value'] ?? 0, 2); ?></p>
        </div>
        <div class="stat-card">
            <h4>Current View</h4>
            <p><?php echo count($products); ?> Pairs</p>
        </div>
    </div>

    <div class="filter-wrapper">
        <form method="GET" class="filter-form" id="inventoryFilter">
            <input type="text" name="search" placeholder="Search by Model or SKU..." 
                   value="<?php echo htmlspecialchars($search); ?>" 
                   style="flex: 2;">
            
            <select name="category" style="flex: 1;" onchange="document.getElementById('inventoryFilter').submit();">
                <option value="">All Divisions</option>
                <option value="Men" <?php if($cat_filter == 'Men') echo 'selected'; ?>>Men's Performance</option>
                <option value="Women" <?php if($cat_filter == 'Women') echo 'selected'; ?>>Women's Performance</option>
                <option value="Kids" <?php if($cat_filter == 'Kids') echo 'selected'; ?>>Young Athletes</option>
            </select>

            <?php if(!empty($search) || !empty($cat_filter)): ?>
                <a href="all_products.php" class="btn-action" style="background: #ddd; border: none; padding: 12px 25px;">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-container">
        <?php if (count($products) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Footwear Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Availability</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $item): 
                    $identifier = !empty($item['hashed_id']) ? $item['hashed_id'] : $item['id'];
                ?>
                <tr>
                    <td>
                        <div class="product-info-wrapper">
                            <?php if (!empty($item['photo']) && file_exists('../uploads/' . $item['photo'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($item['photo']); ?>" class="product-img">
                            <?php else: ?>
                                <div style="width:70px; height:70px; background:#eee; display:flex; align-items:center; justify-content:center; font-size:9px; font-weight:800; color:#888;">NO IMAGE</div>
                            <?php endif; ?>
                            <div>
                                <span class="product-name-text"><?php echo htmlspecialchars($item['item_name']); ?></span>
                                <span style="font-size:10px; opacity:0.6;">SKU: <?php echo strtoupper(substr($identifier, 0, 8)); ?></span>
                            </div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($item['category']); ?></td>
                    <td><span class="price-text">₱<?php echo number_format($item['price'], 2); ?></span></td>
                    <td>
                        <?php echo htmlspecialchars($item['stock']); ?> PAIRS
                        <?php if($item['stock'] <= 5): ?>
                            <span class="status-badge low-stock">Low Stock</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: center;">
                        <a href="../items/edit_item.php?hid=<?php echo htmlspecialchars($identifier); ?>" class="btn-action">Edit</a>
                  <a href="#" class="btn-action" onclick="confirmArchive(event, '<?php echo htmlspecialchars($identifier); ?>')">Archive</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div style="text-align:center; padding: 100px; border: 2px dashed #eee; background: #fafafa;">
                <p style="font-weight:800; color:#ccc; text-transform:uppercase; letter-spacing: 2px;">
                    No footwear detected for "<?php echo htmlspecialchars($search); ?>"
                </p>
                <a href="all_products.php" style="color: var(--nike-orange); font-size: 12px; font-weight: 800; text-decoration: none; margin-top: 10px; display: inline-block;">VIEW ALL INVENTORY</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function confirmArchive(event, hid) {
    event.preventDefault();
    Swal.fire({
        title: 'ARCHIVE PRODUCT?',
        text: "This item will be moved to the archive vault and hidden from the catalog.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff6b00',
        cancelButtonColor: '#111',
        confirmButtonText: 'YES, ARCHIVE',
        cancelButtonText: 'CANCEL',
        background: '#fff',
        color: '#111'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../admin/manage_items.php?action=archive&hid=" + hid;
        }
    });
}
</script>

</body>
</html>