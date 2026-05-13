<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['super_admin']);

// Fetch Archived Admins
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' AND is_archived = 1 ORDER BY updated_at DESC");
$stmt->execute();
$archived_admins = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Vault - Archived Admins</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-light-gray: #f5f5f5;
            --nike-border: #e5e5e5;
            --nike-gray: #757575;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', sans-serif; }
        
        body { background: var(--nike-white); color: var(--nike-black); }

        .main-content { 
            margin-left: 260px; 
            padding: 40px; 
        }

        /* HEADER SECTION */
        .page-header {
            margin-bottom: 40px;
            border-bottom: 2px solid var(--nike-black);
            padding-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .page-header h1 { 
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase; 
            font-size: 2.5rem; 
            letter-spacing: -1px;
            line-height: 1;
            font-style: italic;
        }

        .page-header small { 
            font-weight: 700;
            text-transform: uppercase;
            color: var(--nike-orange);
            letter-spacing: 1px;
        }

        /* TABLE DESIGN */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: var(--nike-black);
            color: var(--nike-white);
            text-transform: uppercase;
            font-weight: 900;
            font-size: 0.8rem;
            letter-spacing: 1px;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid var(--nike-border);
            font-size: 0.95rem;
        }

        tr:hover { background: var(--nike-light-gray); }

        .admin-name {
            font-weight: 800;
            /* BINAGO: Tinanggal ang text-transform: uppercase */
            font-size: 1rem;
            color: var(--nike-black);
        }

        .status-tag {
            background: var(--nike-black);
            color: var(--nike-white);
            padding: 4px 10px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            border-radius: 2px;
        }

        /* NIKE STYLE BUTTON */
        .btn-restore {
            background: var(--nike-black);
            color: var(--nike-white);
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            cursor: pointer;
            transition: 0.2s ease;
            letter-spacing: 0.5px;
        }

        .btn-restore:hover {
            background: var(--nike-orange);
            transform: scale(1.05);
        }

        .empty-state {
            text-align: center;
            padding: 100px 0;
            color: #ccc;
        }
        .empty-state h3 { font-size: 2rem; font-weight: 900; text-transform: uppercase; font-style: italic; }

        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 20px; }
            .page-header h1 { font-size: 1.8rem; }
        }
    </style>
</head>

<body>

    <?php include '../includes/superadmin_sidebar.php'; ?>

    <main class="main-content">

        <div class="page-header">
            <div>
                <small>Archive Management</small>
                <h1>The Vault</h1>
            </div>
            <div style="text-align: right; color: var(--nike-gray);">
                <span style="font-size: 0.8rem; font-weight: bold;">Total Items: <?php echo count($archived_admins); ?></span>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Admin Profile</th>
                        <th>Email / Account</th>
                        <th>Status</th>
                        <th style="text-align: center;">Command</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($archived_admins) > 0): ?>
                        <?php foreach ($archived_admins as $admin): ?>
                        <tr>
                            <td>
                                <div class="admin-name"><?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></div>
                                <span style="font-size: 11px; color: #888;">ID: #00<?php echo $admin['id']; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($admin['email']); ?></td>
                            <td><span class="status-tag">Archived</span></td>
                            <td style="text-align: center;">
                                <button class="btn-restore" onclick="confirmRestore(<?php echo $admin['id']; ?>, '<?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?>')">
                                    Reactivate
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <h3>Vault is Empty</h3>
                                    <p>No archived administrators found in the database.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        function confirmRestore(userId, fullName) {
            Swal.fire({
                title: 'REACTIVATE ACCOUNT?',
                /* BINAGO: Tinanggal ang .toUpperCase() sa fullName para ipakita ang actual casing sa alert */
                text: "Restore access for " + fullName + "? They will regain full admin privileges.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#111111',
                cancelButtonColor: '#ff6b00',
                confirmButtonText: 'YES, RESTORE',
                cancelButtonText: 'CANCEL',
                background: '#ffffff',
                color: '#111111',
                borderRadius: '0px',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '../admin/manage_admins.php?action=restore&id=' + userId;
                }
            })
        }

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('msg') === 'Restored') {
            Swal.fire({
                icon: 'success',
                title: 'SUCCESS',
                text: 'ACCOUNT HAS BEEN RESTORED TO ACTIVE STATUS.',
                confirmButtonColor: '#111111'
            });
        }
    </script>

</body>
</html>