<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['admin']);

// Fetch archived products
$stmt = $pdo->prepare("SELECT * FROM products WHERE status = 'archived' ORDER BY id DESC");
$stmt->execute();
$archived = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Vault | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-gray: #f5f5f5;
            --nike-border: #e5e5e5;
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 60px;
            animation: fadeIn 0.8s ease-out;
        }

        .header-section {
            margin-bottom: 50px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .header-section h2 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2.5rem;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -1.5px;
            line-height: 1;
        }

        .header-section p {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #8d8d8d;
            margin-top: 10px;
        }

        .table-container { width: 100%; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }

        th {
            padding: 15px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #8d8d8d;
            border-bottom: 1px solid var(--nike-border);
            text-align: left;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid var(--nike-border);
            color: #888;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #fafafa;
        }

        .item-name {
            font-weight: 700;
            color: #444;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }

        .btn-restore {
            text-decoration: none;
            background: var(--nike-black);
            color: white;
            padding: 10px 20px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-restore:hover {
            background: var(--nike-orange);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
        }

        .no-data {
            text-align: center;
            padding: 100px 0;
        }

        .no-data h3 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 3rem;
            color: #eee;
            text-transform: uppercase;
            font-style: italic;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 30px; }
        }
    </style>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>

<main class="main-content">
    <div class="header-section">
        <div>
            <h2>The Vault</h2>
            <p>Archived Inventory & Decommissioned Gear</p>
        </div>
        <div style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--nike-orange);">
            Status: Secure Storage
        </div>
    </div>

    <div class="table-container">
        <?php if (count($archived) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Product Designation</th>
                    <th>Division</th>
                    <th>Last Known MSRP</th>
                    <th style="text-align: center;">Operational Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($archived as $item): ?>
              <tr>
                    <td>
                        <div class="item-name"><?php echo htmlspecialchars($item['item_name']); ?></div>
                        <span style="font-size: 10px; color: #ccc;">UUID: <?php echo strtoupper(substr($item['hashed_id'], 0, 12)); ?></span>
                    </td>
                    <td style="font-weight: 600; font-size: 12px;"><?php echo strtoupper($item['category']); ?></td>
                    <td style="font-family: monospace; font-weight: 600;">₱<?php echo number_format($item['price'], 2); ?></td>
                    <td style="text-align: center;">
                        <a href="../actions/restore_item.php?hid=<?php echo $item['hashed_id']; ?>" 
                           class="btn-restore"
                           onclick="confirmRestore(event, '<?php echo $item['hashed_id']; ?>')">
                            Restore to Floor
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="no-data">
                <h3>Vault Empty</h3>
                <p style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: #ccc;">No archived assets found in the system.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmRestore(event, hid) {
    event.preventDefault();

    Swal.fire({
        title: 'REACTIVATE THIS PRODUCT?',
        text: "This will return the item to inventory.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ff6b00',
        cancelButtonColor: '#111',
        confirmButtonText: 'YES, RESTORE'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../actions/restore_item.php?hid=" + hid;
        }
    });
}
</script>

</body>
</html>