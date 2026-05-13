<?php
require 'db.php';
session_start();

$alert_status = "";
$alert_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = htmlspecialchars(trim($_POST['first_name']));
    $lname = htmlspecialchars(trim($_POST['last_name']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $hashed_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = 'regular';

    try {
        $sql = "INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$fname, $lname, $email, $hashed_password, $role])) {
            $alert_status = "success";
            $alert_message = "WELCOME TO THE TEAM!";
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $alert_status = "error";
            $alert_message = "EMAIL ALREADY IN USE";
        } else {
            $alert_status = "error";
            $alert_message = "SYSTEM ERROR";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Become a Member | The Vault Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-border: #e5e5e5;
            --nike-gray: #757575;
        }

        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', sans-serif; }
        
        body { 
            height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            background: var(--nike-white); 
            color: var(--nike-black);
        }

        .register-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 40px 25px;
            text-align: center;
            animation: slideUp 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .brand-logo {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2rem;
            font-style: italic;
            letter-spacing: -2px;
            text-transform: uppercase;
            line-height: 1;
        }

        .brand-sub {
            font-weight: 900;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--nike-orange);
            margin-bottom: 30px;
            display: block;
        }

        h2 {
            font-weight: 900;
            font-size: 1.6rem;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        p.subtitle {
            font-size: 13px;
            color: var(--nike-gray);
            margin-bottom: 30px;
            line-height: 1.5;
        }

        form { text-align: left; }
        .input-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

        input {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border: 1.5px solid var(--nike-border);
            border-radius: 0;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus { border-color: var(--nike-black); }

        button {
            width: 100%;
            padding: 18px;
            border: none;
            background: var(--nike-black);
            color: white;
            font-size: 14px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            border-radius: 40px; 
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover { background: #333; transform: translateY(-2px); }

        .login-link {
            margin-top: 25px;
            font-size: 13px;
            color: var(--nike-gray);
        }

        .login-link a {
            color: var(--nike-black);
            font-weight: 800;
            text-decoration: none;
            border-bottom: 2px solid var(--nike-orange);
        }

        /* SweetAlert Custom Font */
        .swal2-title, .swal2-content {
            font-family: 'Inter', sans-serif !important;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="brand-logo">THE VAULT HUB</div>
    <span class="brand-sub">Member Club</span>

    <h2>BECOME A MEMBER</h2>
    <p class="subtitle">Create your Luxe Stride Member profile and get first access to the very best of our inventory and community.</p>

    <form method="POST">
        <div class="input-row">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
        </div>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        
        <button type="submit">Join Us</button>
    </form>
    
    <div class="login-link">
        Already a member? <a href="login.php">Sign In.</a>
    </div>
</div>

<?php if ($alert_status !== ""): ?>
<script>
    Swal.fire({
        icon: '<?php echo $alert_status; ?>',
        title: '<?php echo $alert_message; ?>',
        confirmButtonColor: '#111111',
        background: '#ffffff',
        // Pinaganda ang Success Alert
        <?php if ($alert_status === "success"): ?>
        text: 'Athlete profile created. Redirecting to locker room...',
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false,
        willClose: () => {
            window.location.href = 'login.php';
        }
        <?php else: ?>
        // Kapag error (halimbawa email taken)
        text: 'Please check your details and try again.',
        <?php endif; ?>
    });
</script>
<?php endif; ?>

</body>
</html>