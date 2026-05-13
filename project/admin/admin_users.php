<?php
require '../config/auth_check.php';
require '../config/db.php';

checkRole(['admin']); 

// Fetch all Active Regular Users
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'regular' AND is_archived = 0 ORDER BY id DESC");
$stmt->execute();
$regular_users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity Control | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&family=Roboto+Mono&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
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

        .header-section {
            margin-bottom: 50px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 25px;
        }

        .header-section h2 {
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
            color: var(--nike-orange);
            margin-top: 5px;
        }

        .card {
            background: #fafafa;
            border: 1px solid var(--nike-border);
            padding: 40px;
            margin-bottom: 40px;
            position: relative;
        }

        .card::before {
            content: "";
            position: absolute;
            top: -1px;
            left: -1px;
            width: 10px;
            height: 10px;
            background: var(--nike-black);
        }

        .card h3 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-form { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) auto; gap: 20px; align-items: end; }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 800;
            font-size: 10px;
            text-transform: uppercase;
            color: #888;
        }
        
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px 0;
            border: none;
            border-bottom: 2px solid #ddd;
            background: transparent;
            font-weight: 600;
            outline: none;
            transition: 0.3s;
        }

        input:focus { border-color: var(--nike-black); }

        .btn-create {
            background: var(--nike-black);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-create:hover { background: var(--nike-orange); }

        table { width: 100%; border-collapse: collapse; }
        th {
            padding: 15px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            color: #888;
            border-bottom: 1px solid var(--nike-border);
            text-align: left;
        }
        td { padding: 25px 15px; border-bottom: 1px solid var(--nike-border); font-size: 14px; }

        .user-name { font-weight: 800; text-transform: uppercase; }
        .user-email { font-family: 'Roboto Mono', monospace; font-size: 13px; color: #666; }

        .reset-box { display: flex; gap: 5px; background: white; padding: 5px; border: 1px solid #ddd; }
        .input-reset { 
            border: none; 
            padding: 5px 10px; 
            font-size: 12px; 
            width: 120px; 
            outline: none;
            font-family: 'Roboto Mono', monospace;
        }
        .btn-reset {
            background: var(--nike-black);
            color: white;
            border: none;
            padding: 5px 12px;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            cursor: pointer;
        }
        
        .btn-archive {
            color: #ff4444;
            text-decoration: none;
            font-weight: 800;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 1px solid #ff4444;
            padding: 10px 15px;
            transition: 0.2s;
        }
        .btn-archive:hover { background: #ff4444; color: white; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<?php include '../includes/admin_sidebar.php'; ?>

<main class="main-content">
    <div class="header-section">
        <h2>Identity Control</h2>
        <p>Access Level: System Administrator // Node: The Vault Hub</p>
    </div>

    <div class="card">
        <h3><span style="color:var(--nike-orange)">[+]</span> Adding New Regular User</h3>
        <form action="../actions/process_admin_user.php" method="POST" class="admin-form">
            <input type="hidden" name="action" value="add_user">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="JUAN" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="DELA CRUZ" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="JUAN@STRIDE.ELITE" required>
            </div>
            <div class="form-group">
                <label>PASSWORD</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-create">Add Regular User</button>
        </form>
    </div>

    <div class="card">
        <h3><span style="color:var(--nike-orange)">[#]</span> Authorized Personnel</h3>
        <table>
            <thead>
                <tr>
                    <th>Identity</th>
                    <th>System Alias (Email)</th>
                    <th style="text-align: right;">Protocol Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($regular_users) > 0): ?>
                    <?php foreach ($regular_users as $u): ?>
                    <tr>
                        <td>
                            <div class="user-name"><?php echo htmlspecialchars($u['first_name'] . ' ' . $u['last_name']); ?></div>
                            <div style="font-size: 9px; color: #ccc; font-weight: 800;">STATUS: ACTIVE REGULAR</div>
                        </td>
                        <td><span class="user-email"><?php echo htmlspecialchars($u['email']); ?></span></td>
                        <td>
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 20px;">
                                <form action="../actions/process_admin_user.php" method="POST" class="reset-box">
                                    <input type="hidden" name="action" value="reset_pass">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <input type="password" name="new_password" class="input-reset" placeholder="NEW_PASS" required>
                                    <button type="submit" class="btn-reset">Update</button>
                                </form>
                                
                                <a href="../actions/process_admin_user.php?action=archive&id=<?php echo $u['id']; ?>" 
                                   class="btn-archive" 
                                   onclick="confirmArchive(event, '<?php echo $u['id']; ?>')">
                                   Archived
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center; padding: 60px; color: #ccc; font-weight: 800; text-transform: uppercase; font-style: italic;">No active identities in database.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmArchive(event, id) {
    event.preventDefault();

    Swal.fire({
        title: 'ARCHIVE ALL ACCESS FOR THIS IDENTITY?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff4444',
        cancelButtonColor: '#111',
        confirmButtonText: 'YES, ARCHIVE'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../actions/process_admin_user.php?action=archive&id=" + id;
        }
    });
}
</script>

</body>
</html>