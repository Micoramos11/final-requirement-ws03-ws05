<?php
session_start();
require '../config/db.php'; 
require '../includes/functions.php';

if(!isset($_SESSION['token'])){
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$login_status = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['token']) {
        $login_status = "csrf_error";
    } else {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_archived = 0");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id();
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $full_name = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['full_name'] = $full_name;

            if (isset($_POST['remember_me'])) {
                $remember_token = bin2hex(random_bytes(32));
                
                $updateStmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                $updateStmt->execute([$remember_token, $user['id']]);
                
                setcookie('remember_me', $remember_token, time() + (86400 * 30), "/", "", false, true);
            }

            $action = "LOGIN";
            $details = "User successfully signed into the system.";
            logActivity($pdo, $user['id'], $full_name, $action, $details);

            $login_status = "success";
            $user_role = $user['role'];
        } else {
            $login_status = "auth_error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign In | THE VAULT HUB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-gray: #757575;
            --nike-border: #e5e5e5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: var(--nike-white);
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 40px 20px;
            text-align: center;
            animation: slideUp 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .brand-logo {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2.2rem;
            font-style: italic;
            letter-spacing: -2px;
            text-transform: uppercase;
            margin-bottom: 5px;
            line-height: 1;
        }

        .brand-sub {
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--nike-orange);
            margin-bottom: 40px;
            display: block;
        }

        .login-container h2 {
            text-align: left;
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        form { text-align: left; }
        .input-group { margin-bottom: 20px; }

        label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--nike-black);
            margin-bottom: 8px;
            display: block;
        }

        input {
            width: 100%;
            padding: 16px;
            border: 1.5px solid var(--nike-border);
            border-radius: 0;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
            font-weight: 500;
        }

        input:focus { border-color: var(--nike-black); }

        button {
            width: 100%;
            margin-top: 10px;
            padding: 18px;
            border: none;
            background: var(--nike-black);
            color: white;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
            border-radius: 40px; /* Nike Pill Shape */
        }

        button:hover {
            background: #333;
            transform: scale(1.02);
        }

        .footer-links {
            margin-top: 30px;
            font-size: 13px;
            color: var(--nike-gray);
        }

        .footer-links a {
            color: var(--nike-black);
            text-decoration: none;
            font-weight: 700;
            border-bottom: 1.5px solid var(--nike-orange);
            padding-bottom: 2px;
            margin-left: 5px;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="brand-logo">THE VAULT HUB</div>
    <span class="brand-sub">Inventory Control</span>

    <div class="login-container">
        <h2>Enter your details</h2>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['token']; ?>">

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="name@example.com">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <div class="input-group" style="display: flex; align-items: center; gap: 10px;">
    <input type="checkbox" name="remember_me" id="remember" style="width: auto;">
    <label for="remember" style="margin-bottom: 0;">Remember Me</label>
</div>  

            <button type="submit">Sign In</button>
        </form>

        <div class="footer-links">
            Not a member? <a href="register.php">Join the team.</a>
        </div>
    </div>
</div>

<script>
    <?php if ($login_status === "success"): ?>
        Swal.fire({
            title: 'ACCESS GRANTED',
            text: 'Redirecting to your dashboard...',
            icon: 'success',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        }).then(() => {
            <?php 
                if ($user_role === 'super_admin') echo 'window.location.href = "../superadmin/super_admin_dashboard.php";';
                elseif ($user_role === 'admin') echo 'window.location.href = "../admin/admin_dashboard.php";';
                else echo 'window.location.href = "../user/regular_dashboard.php";';
            ?>
        });

    <?php elseif ($login_status === "auth_error"): ?>
        Swal.fire({
            title: 'ACCESS DENIED',
            text: 'Invalid credentials or account archived.',
            icon: 'error',
            confirmButtonColor: '#111111'
        });

    <?php elseif ($login_status === "csrf_error"): ?>
        Swal.fire({
            title: 'SECURITY ALERT',
            text: 'Invalid session token. Please refresh.',
            icon: 'warning',
            confirmButtonColor: '#111111'
        });
    <?php endif; ?>
</script>

</body>
</html>