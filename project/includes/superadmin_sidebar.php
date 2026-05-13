<?php
// Kunin ang kasalukuyang file name para sa highlighting
$current_page = basename($_SERVER['PHP_SELF']);
$current_role = $_SESSION['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        /* NIKE-INSPIRED BRANDING */
        :root {
            --sidebar-width: 260px;
            --nike-black: #111111;      /* Deep Matte Black */
            --nike-orange: #ff6b00;     /* Classic Nike Heritage Orange */
            --nike-white: #ffffff;
            --nike-gray: #757575;       /* Secondary text */
            --nike-hover: #1a1a1a;      /* Hover background */
        }

        body {
            margin: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--nike-black);
            color: var(--nike-white);
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
            z-index: 1000;
            border-right: 1px solid #222;
        }

        /* Header Section */
        .sidebar-header {
            padding: 40px 25px;
            text-align: left;
        }

        .sidebar-header h2 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: -1px;
            color: var(--nike-white);
            text-transform: uppercase;
            font-style: italic;
        }

        .sidebar-header .brand-dot {
            color: var(--nike-orange);
        }

        /* Navigation Links */
        .sidebar a, .dropdown-btn {
            padding: 15px 25px;
            text-decoration: none;
            color: var(--nike-gray);
            display: flex;
            align-items: center;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            transition: all 0.3s ease;
        }

        /* Sidebar Icons Fixed Width */
        .sidebar-icon {
            margin-right: 15px;
            font-size: 1.1rem;
            width: 25px;
            text-align: center;
        }

        /* Hover & Active Effects */
        .sidebar a:hover, .dropdown-btn:hover {
            color: var(--nike-white);
            background: var(--nike-hover);
        }

        /* --- ACTIVE STATE (The Highlight) --- */
        .active-page {
            color: var(--nike-white) !important;
            background: var(--nike-hover) !important;
            box-shadow: inset 5px 0 0 var(--nike-orange); /* Orange line sa gilid */
        }

        .active-page .sidebar-icon {
            color: var(--nike-orange); /* Orange icon kapag active */
        }

        /* Dropdown Styling */
        .dropdown-container {
            display: none;
            background-color: #080808;
            padding-bottom: 10px;
        }

        .dropdown-container a {
            font-size: 11px;
            padding: 12px 25px 12px 65px; /* Offset for hierarchy */
            color: #555;
        }

        .dropdown-container a:hover {
            color: var(--nike-orange);
        }

        .dropdown-container a.active-page {
            box-shadow: none; /* No side bar for sub-menus for cleaner look */
            color: var(--nike-orange) !important;
        }

        /* Chevron Animation */
        .fa-chevron-right {
            margin-left: auto;
            font-size: 10px;
            transition: transform 0.3s;
        }

        .rotate-chevron {
            transform: rotate(90deg);
        }

        /* Logout Style */
        .logout-btn {
            margin-top: 30px;
            border-top: 1px solid #222;
            padding-top: 20px !important;
            color: #444 !important;
        }

        .logout-btn:hover {
            color: #ff4444 !important;
        }

        /* Custom Scrollbar */
        .sidebar::-webkit-scrollbar { width: 3px; }
        .sidebar::-webkit-scrollbar-thumb { background: #333; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2>THE VAULT HUB<span class="brand-dot">.</span></h2>
        <p style="color: #444; font-size: 9px; margin-top: 5px; font-weight: bold; letter-spacing: 1px;">MANAGEMENT SYSTEM v2.0</p>
    </div>
    
    <?php $dash_target = ($current_role === 'super_admin') ? '../superadmin/super_admin_dashboard.php' : '../admin/admin_dashboard.php'; ?>
    <a href="<?= $dash_target ?>" class="<?= ($current_page == $dash_target) ? 'active-page' : '' ?>">
        <i class="fa-solid fa-house-chimney sidebar-icon"></i> Dashboard
    </a>
    
    <?php if ($current_role === 'super_admin'): ?>
        <a href="../superadmin/super_admin_manage.php" class="<?= ($current_page == '../superadmin/super_admin_manage.php') ? 'active-page' : '' ?>">
            <i class="fa-solid fa-user-gear sidebar-icon"></i> Admins
        </a>
        <a href="../superadmin/super_admin_archived.php" class="<?= ($current_page == '../superadmin/super_admin_archived.php') ? 'active-page' : '' ?>">
            <i class="fa-solid fa-box-archive sidebar-icon"></i> Archive
        </a>
        <a href="../superadmin/superadmin_activitylogs.php" class="<?= ($current_page == '../superadmin/superadmin_activitylogs.php') ? 'active-page' : '' ?>">
            <i class="fa-solid fa-clock-rotate-left sidebar-icon"></i> Logs
        </a>

    <?php else: ?>
        <button class="dropdown-btn">
            <i class="fa-solid fa-shoe-prints sidebar-icon"></i> Footwear 
            <i class="fa-solid fa-chevron-right"></i>
        </button>
        <div class="dropdown-container">
            <a href="../admin/admin_all_products.php" class="<?= ($current_page == '../admin/admin_all_products.php') ? 'active-page' : '' ?>">Inventory</a>
            <a href="../admin/admin_add_product.php" class="<?= ($current_page == '../admin/admin_add_product.php') ? 'active-page' : '' ?>">Release New</a>
            <a href="../admin/admin_approve.php" class="<?= ($current_page == '../admin/admin_approve.php') ? 'active-page' : '' ?>">Pending Items</a>
            <a href="../admin/admin_archived_items.php" class="<?= ($current_page == '../admin/admin_archived_items.php') ? 'active-page' : '' ?>">Vault</a>
        </div>

        <button class="dropdown-btn">
            <i class="fa-solid fa-users-viewfinder sidebar-icon"></i> Community 
            <i class="fa-solid fa-chevron-right"></i>
        </button>
        <div class="dropdown-container">
            <a href="../admin/admin_users.php" class="<?= ($current_page == '../admin/admin_users.php') ? 'active-page' : '' ?>">Athletes</a>
            <a href="../admin/admin_archived_users.php" class="<?= ($current_page == '../admin/admin_archived_users.php') ? 'active-page' : '' ?>">Inactive</a>
        </div>
    <?php endif; ?>

    <a href="../auth/logout.php" class="logout-btn">
        <i class="fa-solid fa-arrow-right-from-bracket sidebar-icon"></i> Log Out
    </a>  
</div>

<script>
    // Dropdown Functionality
    var dropdowns = document.getElementsByClassName("dropdown-btn");
    
    for (var i = 0; i < dropdowns.length; i++) {
        dropdowns[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var chevron = this.querySelector(".fa-chevron-right");
            var dropdownContent = this.nextElementSibling;
            
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
                chevron.classList.remove("rotate-chevron");
            } else {
                dropdownContent.style.display = "block";
                chevron.classList.add("rotate-chevron");
            }
        });
    }

    // Auto-open dropdown if the current page is inside it
    document.addEventListener("DOMContentLoaded", function() {
        var activeSubLink = document.querySelector(".dropdown-container .active-page");
        if (activeSubLink) {
            var container = activeSubLink.parentElement;
            var btn = container.previousElementSibling;
            container.style.display = "block";
            btn.querySelector(".fa-chevron-right").classList.add("rotate-chevron");
            btn.style.color = "white";
        }
    });
</script>

</body>
</html>