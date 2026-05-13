<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['admin']);

// FETCH PENDING PRODUCTS
$stmt = $pdo->prepare("
    SELECT p.id, p.hashed_id, p.item_name, p.category, p.price, p.photo, u.first_name, u.last_name
    FROM products p
    JOIN users u ON p.user_id = u.id
    WHERE p.status = 'pending'
    ORDER BY p.id DESC
");
$stmt->execute();
$pending_items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QC Approvals | THE VAULT HUB</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&family=Roboto+Mono&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-red: #e74c3c;
            --nike-green: #27ae60;
            --nike-border: #eeeeee;
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); overflow-x: hidden; }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 60px;
            animation: fadeIn 0.8s ease-out;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 50px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 25px;
        }

        .header-section h2 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2.8rem;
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
            color: var(--nike-orange);
            margin-top: 10px;
        }

        .back-link {
            text-decoration: none;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            color: var(--nike-black);
            letter-spacing: 1px;
            border-bottom: 2px solid var(--nike-black);
            padding-bottom: 4px;
        }

        .table-container { width: 100%; overflow-x: auto; }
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

        tbody tr {
            border-bottom: 1px solid var(--nike-border);
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        tbody tr:hover {
            background: var(--nike-black);
            color: var(--nike-white);
            transform: scale(1.002);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        td { padding: 20px 15px; vertical-align: middle; }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: #f9f9f9;
            border: 1px solid var(--nike-border);
        }

        .item-title { font-weight: 800; text-transform: uppercase; font-size: 14px; display: block; }

        .user-tag {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            background: #f0f0f0;
            padding: 4px 10px;
            color: var(--nike-black);
            display: inline-block;
        }

        tr:hover .user-tag { background: #333; color: white; }

        .action-flex { display: flex; align-items: center; justify-content: center; gap: 10px; }

        .btn-action {
            text-decoration: none;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            min-width: 100px;
            border: 2px solid transparent;
            transition: 0.2s;
            cursor: pointer;
        }

        .btn-approve { background: var(--nike-green); color: white; }
        .btn-reject { background: transparent; border-color: #ddd; color: #888; }

        .btn-approve:hover { background: #1e8449; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3); }
        .btn-reject:hover { background: var(--nike-red) !important; color: white !important; border-color: var(--nike-red) !important; transform: translateY(-2px); }

        #toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--nike-black);
            color: white;
            padding: 16px 28px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            border-left: 5px solid var(--nike-orange);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transform: translateX(120%);
            transition: transform 0.5s;
            z-index: 9999;
        }
        #toast.show { transform: translateX(0); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>

<main class="main-content">
    <div class="header-section">
        <div>
            <h2>Pending Approvals</h2>
            <p>Quality control for new product submissions</p>
        </div>
        <a href="admin_all_products.php" class="back-link">Inventory Ledger →</a>
    </div>

    <div class="table-container">
        <?php if (count($pending_items) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Visual Asset</th>
                    <th>Product Designation</th>
                    <th>Division</th>
                    <th>Proposed Price</th>
                    <th>Requester</th>
                    <th style="text-align: center;">Decision</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pending_items as $item): 
                    $identifier = !empty($item['hashed_id']) ? $item['hashed_id'] : $item['id'];
                ?>
                <tr>
                    <td>
                        <?php if (!empty($item['photo'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($item['photo']); ?>" class="product-img">
                        <?php else: ?>
                            <div style="width:80px; height:80px; background:#eee; display:flex; align-items:center; justify-content:center; font-size:9px; font-weight:800; color:#aaa;">NO ASSET</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="item-title"><?php echo htmlspecialchars($item['item_name']); ?></span>
                        <span style="font-size: 10px; opacity: 0.6; font-family: 'Roboto Mono';">REF: <?php echo htmlspecialchars($identifier); ?></span>
                    </td>
                    <td><?php echo htmlspecialchars($item['category']); ?></td>
                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                    <td><span class="user-tag"><?php echo htmlspecialchars($item['first_name'] . ' ' . $item['last_name']); ?></span></td>
                    <td style="text-align: center;">
                        <div class="action-flex">
                            <a href="../actions/process_approval.php?action=approve&hid=<?php echo $identifier; ?>" 
                               class="btn-action btn-approve" 
                               onclick="confirmApprove(event, '<?php echo $identifier; ?>')">Approve</a>
                            
                            <a href="../actions/process_approval.php?action=reject&hid=<?php echo $identifier; ?>" 
                               class="btn-action btn-reject" 
                               onclick="confirmReject(event, '<?php echo $identifier; ?>')">Reject</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</main>

<div id="toast">Update Successful</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmApprove(event, hid) {
    event.preventDefault();
    Swal.fire({
        title: 'APPROVE THIS PAIR?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#27ae60',
        confirmButtonText: 'YES, APPROVE'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../actions/process_approval.php?action=approve&hid=" + hid;
        }
    });
}

function confirmReject(event, hid) {
    event.preventDefault();
    Swal.fire({
        title: 'REJECT SUBMISSION?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        confirmButtonText: 'YES, REJECT'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../actions/process_approval.php?action=reject&hid=" + hid;
        }
    });
}
</script>

<script>
const urlParams = new URLSearchParams(window.location.search);
const msg = urlParams.get('msg');

if (msg) {
    const toast = document.getElementById('toast');
    toast.innerText = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 4000);
}
</script>

</body>
</html>