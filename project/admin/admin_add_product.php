<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['admin']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Release New Gear | The Vault Hub</title>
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
            display: flex;
            justify-content: center;
            animation: fadeIn 0.8s ease-out;
        }

        .form-container {
            width: 100%;
            max-width: 700px;
            background: white;
            padding: 0; /* Clean look, no card borders needed */
        }

        /* HEADER SECTION */
        .header-section {
            margin-bottom: 50px;
            border-bottom: 3px solid var(--nike-black);
            padding-bottom: 20px;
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
            color: var(--nike-orange);
            margin-top: 10px;
        }

        /* FORM INPUTS */
        .form-group { margin-bottom: 30px; }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8d8d8d;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 15px 0; /* Nike minimalist style: only bottom border */
            border: none;
            border-bottom: 2px solid var(--nike-border);
            border-radius: 0;
            font-size: 1.1rem;
            font-weight: 600;
            outline: none;
            transition: 0.3s;
            background: transparent;
        }

        input:focus, select:focus {
            border-color: var(--nike-black);
        }

        /* CUSTOM FILE INPUT */
        input[type="file"] {
            padding: 20px;
            border: 2px dashed var(--nike-border);
            width: 100%;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="file"]:hover {
            border-color: var(--nike-orange);
            background: #fffcf9;
        }

        /* TWO COLUMN ROW */
        .form-row {
            display: flex;
            gap: 30px;
        }
        .form-row .form-group { flex: 1; }

        /* SUBMIT BUTTON */
        .btn-submit {
            background: var(--nike-black);
            color: white;
            border: none;
            padding: 20px;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
            margin-top: 20px;
        }

        .btn-submit:hover {
            background: var(--nike-orange);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 107, 0, 0.2);
        }

        .file-help {
            font-size: 10px;
            font-weight: 600;
            color: #aaa;
            margin-top: 8px;
            text-transform: uppercase;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content { margin-left: 0; padding: 30px; }
            .form-row { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body>

    <?php include '../includes/admin_sidebar.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <div class="header-section">
                <h2>Release New Gear</h2>
                <p>Product Listing & Performance Data</p>
            </div>

            <form action="../admin/manage_items.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_item">

                <div class="form-group">
                    <label>Product Model Name</label>
                    <input type="text" name="item_name" placeholder="e.g. AIR MAX PULSE" required>
                </div>

                <div class="form-group">
                    <label>Athlete Category</label>
                    <select name="category" required>
                        <option value="" disabled selected>SELECT CATEGORY</option>
                        <option value="Men">MEN'S FOOTWEAR</option>
                        <option value="Women">WOMEN'S FOOTWEAR</option>
                        <option value="Kids">KIDS' FOOTWEAR</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>MSRP (Price in PHP)</label>
                        <input type="number" step="0.01" name="price" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label>Stock Count</label>
                        <input type="number" name="stock" placeholder="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Visual Asset (Product Photo)</label>
                    <input type="file" name="photo" accept="image/*" required>
                    <p class="file-help">Studio quality assets only: JPG, PNG, WEBP (Max 2MB).</p>
                </div>

                <button type="submit" class="btn-submit">Confirm Product Release</button>
            </form>
        </div>
    </main>

</body>
</html>