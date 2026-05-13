<?php
// Kunin ang filename ng kasalukuyang page para sa highlighting logic
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        /* NIKE-INSPIRED BRANDING - REGULAR ADMIN VERSION */
        :root {
            --sidebar-width: 260px;
            --nike-black: #111111;      /* Deep Matte Black */
            --nike-orange: #ff6b00;     /* Classic Nike Heritage Orange */
            --nike-white: #ffffff;
            --nike-gray: #757575;       /* Text color for secondary links */
            --nike-hover: #1a1a1a;      /* Subtle dark gray for hover */
            --nike-border: #222222;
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
            border-right: 1px solid var(--nike-border);
        }

        /* Header Section */
        .sidebar-header {
            padding: 50px 25px 30px;
            text-align: left;
        }

        .sidebar-header h2 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 900; 
            letter-spacing: -1.5px; 
            color: var(--nike-white);
            text-transform: uppercase;
            font-style: italic;
            line-height: 1;
        }

        .sidebar-header .brand-dot {
            color: var(--nike-orange);
        }

        .role-badge {
            display: inline-block;
            margin-top: 8px;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--nike-gray);
            border: 1px solid var(--nike-gray);
            padding: 2px 8px;
        }

        /* Section Labels */
        .menu-label {
            padding: 25px 25px 10px;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #444;
        }

        /* Links and Buttons */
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
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: 0.2s ease-in-out;
            outline: none;
        }

        .sidebar-icon {
            margin-right: 15px;
            font-size: 1rem;
            width: 20px;
            text-align: center;
            transition: 0.2s;
        }

        /* --- ACTIVE STATE HIGHLIGHT --- */
        .active-page {
            color: var(--nike-white) !important;
            background: var(--nike-hover);
            box-shadow: inset 4px 0 0 var(--nike-orange);
        }

        .active-page .sidebar-icon {
            color: var(--nike-orange);
            filter: grayscale(0); /* Ibalik ang kulay kung naka-grayscale */
        }

        .sidebar a:hover, .dropdown-btn:hover {
            color: var(--nike-white);
            background: var(--nike-hover);
        }

        /* Dropdown Styling */
        .dropdown-container {
            display: none;
            background-color: #000000;
        }

        .dropdown-container a {
            font-size: 11px;
            padding: 12px 25px 12px 60px;
            color: #555;
            font-weight: 600;
        }

        .dropdown-container a:hover {
            color: var(--nike-orange);
            background: none;
            box-shadow: none;
        }

        .dropdown-container a.active-page {
            color: var(--nike-orange) !important;
            box-shadow: none;
        }

        /* Chevron Icon */
        .fa-chevron-down {
            margin-left: auto;
            font-size: 10px;
            transition: transform 0.3s;
        }

        .rotate-icon {
            transform: rotate(180deg);
        }

        /* Logout Style */
        .logout-btn {
            margin-top: 40px;
            border-top: 1px solid var(--nike-border) !important;
            padding-top: 25px !important;
            color: #ff4444 !important;
            padding-bottom: 40px !important;
        }

        .logout-btn:hover {
            background: rgba(255, 68, 68, 0.05) !important;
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
        <div class="role-badge">Store Admin</div>
    </div>
    
    <div class="menu-label">Performance</div>
    <a href="../admin/admin_dashboard.php" class="<?= ($current_page == '../admin/admin_dashboard.php') ? 'active-page' : '' ?>">
        <i class="fa-solid fa-chart-line sidebar-icon"></i> Dashboard
    </a>
    
    <div class="menu-label">Inventory Management</div>
    <button class="dropdown-btn">
        <i class="fa-solid fa-shoe-prints sidebar-icon"></i> Footwear 
        <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div class="dropdown-container">
        <a href="../admin/admin_all_products.php" class="<?= ($current_page == '../admin/admin_all_products.php') ? 'active-page' : '' ?>">All Inventory</a>
        <a href="../admin/admin_add_product.php" class="<?= ($current_page == '../admin/admin_add_product.php') ? 'active-page' : '' ?>">Release New Pair</a>
        <a href="../admin/admin_approve.php" class="<?= ($current_page == '../admin/admin_approve.php') ? 'active-page' : '' ?>">Pending Approvals</a>
        <a href="../admin/admin_archived_items.php" class="<?= ($current_page == '../admin/admin_archived_items.php') ? 'active-page' : '' ?>">The Vault</a>
    </div>

    <div class="menu-label">Community</div>
    <button class="dropdown-btn">
        <i class="fa-solid fa-user-group sidebar-icon"></i> Membership 
        <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div class="dropdown-container">
        <a href="../admin/admin_users.php" class="<?= ($current_page == '../admin/admin_users.php') ? 'active-page' : '' ?>">Manage Users</a>
        <a href="../admin/admin_archived_users.php" class="<?= ($current_page == '../admin/admin_archived_users.php') ? 'active-page' : '' ?>">Inactive List</a>
    </div>

    <div class="menu-label">Account</div>
    <a href="../auth/logout.php" class="logout-btn">
        <i class="fa-solid fa-power-off sidebar-icon"></i> Log Out
    </a>
</div>

<script>
    /* DROPDOWN LOGIC */
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var chevron = this.querySelector(".fa-chevron-down");
            var dropdownContent = this.nextElementSibling;
            
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
                chevron.classList.remove("rotate-icon");
            } else {
                dropdownContent.style.display = "block";
                chevron.classList.add("rotate-icon");
            }
        });
    }

    /* AUTO-OPEN DROPDOWN IF ACTIVE PAGE IS INSIDE */
    document.addEventListener("DOMContentLoaded", function() {
        var activeLink = document.querySelector(".dropdown-container a.active-page");
        if (activeLink) {
            var container = activeLink.parentElement;
            var button = container.previousElementSibling;
            var chevron = button.querySelector(".fa-chevron-down");
            
            container.style.display = "block";
            chevron.classList.add("rotate-icon");
            button.style.color = "white"; // Highlight the parent button
        }
    });
</script>

</body>
</html>