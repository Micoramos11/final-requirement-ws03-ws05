<?php
require '../config/auth_check.php';
require '../config/db.php';
require '../logs/activity_logs.php'; 

$alert_status = "";
$alert_message = "";


$hid = $_GET['hid'] ?? $_POST['hid'] ?? null;

if (!$hid) {
    header("Location: ../admin/admin_all_products.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $user_name = $_SESSION['user_name'] ?? 'Admin'; 

    $item_name = htmlspecialchars(trim($_POST['item_name']));
    $category  = $_POST['category'];
    $price     = $_POST['price'];
    $stock     = $_POST['stock'];
    $hid       = $_POST['hid']; 

    try {
        $stmt_old = $pdo->prepare("SELECT photo FROM products WHERE hashed_id = ? OR id = ?");
        $stmt_old->execute([$hid, $hid]);
        $old_data = $stmt_old->fetch();
        $photo_name = $old_data['photo'] ?? '';

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $new_photo_name = "shoe_" . time() . "." . $ext;
            $upload_path = '../uploads/' . $new_photo_name;

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                if (!empty($photo_name) && file_exists('uploads/' . $photo_name)) {
                    unlink('../uploads/' . $photo_name);
                }
                $photo_name = $new_photo_name;
            }
        }

        $sql = "UPDATE products SET item_name = ?, category = ?, price = ?, stock = ?, photo = ? WHERE hashed_id = ? OR id = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$item_name, $category, $price, $stock, $photo_name, $hid, $hid])) {
            
           
            $action = "EDIT_GEAR";
            $details = "Admin modified gear: $item_name | New Price: ₱" . number_format($price, 2) . " | Stock: $stock";
            logActivity($pdo, $user_id, $user_name, $action, $details);
           
            $alert_status = "success";
            $alert_message = "Gear updated successfully!";
        }
    } catch (PDOException $e) {
        $alert_status = "error";
        $alert_message = "Error: " . $e->getMessage();
    }
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE hashed_id = ? OR id = ?");
$stmt->execute([$hid, $hid]);
$item = $stmt->fetch();

if (!$item) {
    echo "Item not found.";
    exit;
}

$current_identifier = !empty($item['hashed_id']) ? $item['hashed_id'] : $item['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Gear | STRIDE ELITE</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --nike-black: #111111; --nike-orange: #ff6b00; --nike-white: #ffffff; --nike-border: #e5e5e5; --sidebar-width: 260px; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); }
        .main-content { margin-left: var(--sidebar-width); padding: 60px; display: flex; justify-content: center; animation: fadeIn 0.8s ease-out; }
        .form-container { width: 100%; max-width: 800px; }
        .header-section { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px; border-bottom: 3px solid var(--nike-black); padding-bottom: 20px; }
        .header-section h2 { font-family: 'Archivo Black', sans-serif; font-size: 2.5rem; text-transform: uppercase; font-style: italic; letter-spacing: -1.5px; line-height: 1; }
        .btn-cancel { text-decoration: none; font-size: 11px; font-weight: 900; text-transform: uppercase; color: #8d8d8d; letter-spacing: 1px; transition: 0.3s; }
        .btn-cancel:hover { color: var(--nike-black); }
        .form-group { margin-bottom: 30px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 800; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #8d8d8d; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 15px 0; border: none; border-bottom: 2px solid var(--nike-border); font-size: 1.2rem; font-weight: 600; outline: none; transition: 0.3s; background: transparent; border-radius: 0; }
        input:focus, select:focus { border-color: var(--nike-black); }
        .photo-edit-grid { display: grid; grid-template-columns: 180px 1fr; gap: 30px; background: #fafafa; padding: 30px; border: 1px solid var(--nike-border); align-items: center; }
        .current-img-box { width: 180px; height: 180px; background: white; border: 1px solid var(--nike-border); overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .current-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .photo-edit-grid:hover .current-img { transform: scale(1.1); }
        .form-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 50px; }
        .btn-save { background: var(--nike-black); color: white; border: none; padding: 20px 60px; font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: 0.3s; }
        .btn-save:hover { background: var(--nike-orange); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <?php include '../includes/admin_sidebar.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <div class="header-section">
                <h2>Modify Gear</h2>
                <a href="../admin/admin_all_products.php" class="btn-cancel">Return to Inventory &times;</a>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="hid" value="<?php echo htmlspecialchars($current_identifier); ?>">

                <div class="form-group">
                    <label>Model Designation</label>
                    <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Division / Category</label>
                    <select name="category">
                        <option value="Men" <?php if($item['category'] == 'Men') echo 'selected'; ?>>MEN'S DIVISION</option>
                        <option value="Women" <?php if($item['category'] == 'Women') echo 'selected'; ?>>WOMEN'S DIVISION</option>
                        <option value="Kids" <?php if($item['category'] == 'Kids') echo 'selected'; ?>>KIDS' DIVISION</option>
                    </select>
                </div>

                <div style="display: flex; gap: 40px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Unit Price (PHP)</label>
                        <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Inventory Level</label>
                        <input type="number" name="stock" value="<?php echo $item['stock']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Visual Identity</label>
                    <div class="photo-edit-grid">
                        <div class="current-img-box">
                            <?php if (!empty($item['photo']) && file_exists('../uploads/' . $item['photo'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($item['photo']); ?>" class="current-img" alt="Shoe">
                            <?php else: ?>
                                <span style="font-size: 10px; font-weight: 800; color: #ccc;">NO ASSET</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p style="font-size: 11px; font-weight: 800; margin-bottom: 10px; color: var(--nike-orange);">UPGRADE PHOTO</p>
                            <input type="file" name="photo" accept="image/*" style="border: none; font-size: 12px;">
                            <p style="font-size: 10px; color: #aaa; margin-top: 10px; text-transform: uppercase;">Formats: JPG, WEBP, PNG (MAX 2MB)</p>
                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn-save">Execute Update</button>
                    <span style="font-size: 10px; font-weight: 800; color: #ccc; letter-spacing: 1px;">
                        CORE_ID: <?php echo strtoupper(substr($current_identifier, 0, 12)); ?>
                    </span>
                </div>
            </form>
        </div>
    </main>

    <?php if ($alert_status !== ""): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $alert_status; ?>',
            title: '<?php echo strtoupper($alert_message); ?>',
            background: '#ffffff',
            color: '#111111',
            confirmButtonColor: '#111111',
            timer: 2000,
            showConfirmButton: false,
            willClose: () => {
                <?php if ($alert_status === 'success'): ?>
                    window.location.href = '../admin/admin_all_products.php';
                <?php endif; ?>
            }
        });
    </script>
    <?php endif; ?>

</body>
</html>