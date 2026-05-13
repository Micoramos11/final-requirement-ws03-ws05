<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['super_admin']);

// Fetch Active Admins
$stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin' AND is_archived = 0 ORDER BY created_at DESC");
$stmt->execute();
$admins = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Management | The Vault Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-gray: #757575;
            --nike-light-gray: #f5f5f5;
            --nike-border: #e5e5e5;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); }

        .main-content { 
            margin-left: 260px; 
            padding: 50px; 
        }

        /* HEADER SECTION */
        .page-header {
            margin-bottom: 50px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 20px;
        }

        .page-header h1 { 
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase; 
            font-size: 3rem; 
            letter-spacing: -2px;
            font-style: italic;
            line-height: 0.9;
        }

        .page-header small { 
            font-weight: 700;
            text-transform: uppercase;
            color: var(--nike-orange);
            letter-spacing: 2px;
            font-size: 0.75rem;
        }

        /* FORM CARD */
        .form-card {
            background: var(--nike-light-gray);
            padding: 35px;
            margin-bottom: 50px;
            border-radius: 0;
        }

        .form-card h3 { 
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            margin-bottom: 25px;
            font-size: 1.2rem;
            letter-spacing: -0.5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            align-items: center;
        }

        input {
            padding: 15px;
            border: 2px solid var(--nike-border);
            background: var(--nike-white);
            font-weight: 600;
            font-size: 0.8rem;
            outline: none;
            transition: 0.2s;
        }

        input:focus { border-color: var(--nike-black); }

        /* BUTTONS */
        .btn-create {
            background: var(--nike-black);
            color: var(--nike-white);
            border: none;
            padding: 15px 25px;
            font-weight: 900;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.2s;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .btn-create:hover { background: var(--nike-orange); color: var(--nike-white); }

        /* TABLE SECTION */
        .table-section h3 {
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            margin-bottom: 20px;
            font-size: 1.2rem;
            border-left: 5px solid var(--nike-orange);
            padding-left: 15px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        
        th { 
            background: var(--nike-black); 
            color: var(--nike-white); 
            padding: 15px; 
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td { 
            padding: 20px 15px; 
            border-bottom: 1px solid var(--nike-border);
            font-size: 0.9rem;
        }

        tr:hover { background: var(--nike-light-gray); }

        .btn-update {
            background: var(--nike-black);
            color: var(--nike-white);
            border: none;
            padding: 8px 12px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 10px;
            cursor: pointer;
        }

        .btn-update:hover { background: var(--nike-gray); }

        .btn-archive {
            color: var(--nike-black);
            font-weight: 900;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.75rem;
            border-bottom: 2px solid var(--nike-orange);
            transition: 0.2s;
        }

        .btn-archive:hover { background: var(--nike-orange); color: white; }

        .inline-form { display: flex; gap: 5px; }

        /* ALERT OVERRIDE */
        .nike-swal-popup { border-radius: 0 !important; }
    </style>
</head>

<body>

    <?php include '../includes/superadmin_sidebar.php'; ?>

    <main class="main-content">

        <div class="page-header">
            <small>Internal Roster</small>
            <h1>Manage Admins</h1>
        </div>

        <div class="form-card">
            <h3>Add New Team Member</h3>
            <form action="../admin/manage_admins.php" method="POST" class="form-grid">
                <input type="hidden" name="action" value="add_admin">
                <input type="text" name="first_name" placeholder="First Name" required>
                <input type="text" name="last_name" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-create">Create Account</button>
            </form>
        </div>

        <div class="table-section">
            <h3>Active System Administrators</h3>
            <table>
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email (Username)</th>
                        <th>Reset Password</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $admin): ?>
                    <tr>
                        <td>
                            <span style="font-weight: 800;">
                                <?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?>
                            </span>
                        </td>
                        <td style="color: var(--nike-gray);"><?php echo htmlspecialchars($admin['email']); ?></td>
                        <td>
                            <form action="../admin/manage_admins.php" method="POST" class="inline-form" onsubmit="return confirmUpdate(this);">
                                <input type="hidden" name="action" value="reset_password">
                                <input type="hidden" name="user_id" value="<?php echo $admin['id']; ?>">
                                <input type="password" name="new_password" placeholder="New Password" required style="padding: 5px 10px; width: 140px; font-size: 10px;">
                                <button type="submit" class="btn-update">Update</button>
                            </form>
                        </td>
                        <td>
                            <form action="../admin/manage_admins.php" method="POST" onsubmit="return confirmArchive(this);">
                                <input type="hidden" name="action" value="archive">
                                <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
                                <button type="submit" class="btn-archive">Archive</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($admins)): ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding: 40px; color: var(--nike-gray); text-transform: uppercase; font-weight: 700;">
                            No active admin records found.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

    <script>
        // SweetAlert Confirmations
        function confirmUpdate(form) {
            Swal.fire({
                title: 'UPDATE PASSWORD?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#27ae60',
                cancelButtonColor: '#111',
                confirmButtonText: 'YES, UPDATE'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }

        function confirmArchive(form) {
            Swal.fire({
                title: 'ARCHIVE ACCOUNT?',
                text: 'Access will be revoked immediately.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff4444',
                cancelButtonColor: '#111',
                confirmButtonText: 'YES, ARCHIVE'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        }

        // Optional success alert for new admin added
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('msg') === 'AdminAdded') {
            Swal.fire({
                icon: 'success',
                title: 'TEAM UPDATED',
                text: 'New admin has been successfully registered.',
                confirmButtonColor: '#111111',
                customClass: { popup: 'nike-swal-popup' }
            });
        }
    </script>

</body>
</html>