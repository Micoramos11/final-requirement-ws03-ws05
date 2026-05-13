<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../includes/functions.php';
checkRole(['admin']);

// Fetch Archived Regular Users
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'regular' AND is_archived = 1 ORDER BY created_at DESC");
$stmt->execute();
$archived_users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archived Identities | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&family=Roboto+Mono&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-green: #27ae60;
            --nike-white: #ffffff;
            --nike-border: #eeeeee;
            --sidebar-width: 260px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 60px;
            animation: fadeIn 0.8s ease-out;
        }

        /* HEADER SECTION */
        .header-section {
            margin-bottom: 50px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 25px;
        }

        .header-section h1 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2.5rem;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -1.5px;
        }

        .header-section p {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #888;
            margin-top: 5px;
        }

        /* TABLE CONTAINER */
        .table-container { 
            width: 100%; 
            background: #fafafa;
            border: 1px solid var(--nike-border);
            padding: 20px;
        }

        table { width: 100%; border-collapse: collapse; }

        th { 
            padding: 15px; 
            font-size: 10px; 
            font-weight: 800; 
            text-transform: uppercase; 
            color: #888;
            border-bottom: 1px solid var(--nike-border);
            text-align: left;
            letter-spacing: 1px;
        }

        td { 
            padding: 20px 15px; 
            border-bottom: 1px solid var(--nike-border);
            color: #444;
            font-size: 14px;
        }

        tr:hover { background-color: #f5f5f5; }

        .user-name {
            font-weight: 800;
            text-transform: uppercase;
            color: #999; /* Muted since they are archived */
        }

        .user-email {
            font-family: 'Roboto Mono', monospace;
            font-size: 13px;
            color: #aaa;
        }

        .date-text {
            font-family: 'Roboto Mono', monospace;
            font-size: 11px;
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
        }

        /* RESTORE BUTTON */
        .btn-restore {
            text-decoration: none;
            background: var(--nike-black);
            color: white;
            padding: 10px 18px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .btn-restore:hover {
            background: var(--nike-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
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
    </style>
</head>
<body>

    <?php include "../includes/admin_sidebar.php"; ?>

    <main class="main-content">
        <div class="header-section">
            <h1>Archived Identities</h1>
            <p>Access Revoked // Identity Vault // Restricted Nodes</p>
        </div>

        <div class="table-container">
            <?php if (count($archived_users) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Subject Name</th>
                        <th>Alias (Email)</th>
                        <th>Revocation Date</th>
                        <th style="text-align: center;">Protocol</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($archived_users as $u): ?>
                    <tr>
                        <td>
                            <div class="user-name"><?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?></div>
                            <span style="font-size: 9px; color: #ccc; font-weight: 800;">ID: #USR-<?php echo $u['id']; ?></span>
                        </td>
                        <td><span class="user-email"><?php echo htmlspecialchars($u['email']); ?></span></td>
                        <td class="date-text">
                            <?php 
                            echo !empty($u['archived_at']) 
                                ? date("d.m.Y // H:i", strtotime($u['archived_at'])) 
                                : 'NULL_DATE';
                            ?>
                        </td>
                        <td style="text-align: center;">
                            <button 
                               class="btn-restore"
                               onclick="confirmRestore(<?php echo $u['id']; ?>)">
                                Restore Identity
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <div class="no-data">
                    <h3>Vault Empty</h3>
                    <p style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: #ccc;">No deactivated accounts found.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmRestore(userId) {
            Swal.fire({
                title: 'RE-AUTHORIZE SYSTEM ACCESS?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#27ae60',
                cancelButtonColor: '#111',
                confirmButtonText: 'YES, RESTORE'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "../actions/process_admin_user.php?action=restore&id=" + userId;
                }
            });
        }
    </script>

</body>
</html>