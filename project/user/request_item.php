<?php
require '../config/auth_check.php';
require '../config/db.php';
checkRole(['regular']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Gear | The Vault Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --nike-black: #111111;
            --nike-orange: #ff6b00;
            --nike-white: #ffffff;
            --nike-gray: #f5f5f5;
            --nike-border: #e5e5e5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--nike-white); color: var(--nike-black); }

        /* NAVIGATION */
        .navbar {
            background: var(--nike-white);
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--nike-border);
        }

        .logo { 
            font-family: 'Archivo Black', sans-serif; 
            font-size: 1.5rem; 
            text-transform: uppercase; 
            font-style: italic;
            text-decoration: none;
            color: var(--nike-black);
            letter-spacing: -1px;
        }
        
        .logo span { color: var(--nike-orange); }

        /* FORM CONTAINER */
        .container { max-width: 700px; margin: 80px auto; padding: 0 20px; animation: fadeIn 0.6s ease-out; }

        .form-card { background: var(--nike-white); padding: 0; }

        .header-box {
            border-left: 8px solid var(--nike-black);
            padding-left: 25px;
            margin-bottom: 50px;
        }

        .header-box h2 {
            font-family: 'Archivo Black', sans-serif;
            font-size: 2.5rem;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -1px;
            line-height: 1;
        }

        .header-box p {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #888;
            margin-top: 10px;
        }

        .form-group { margin-bottom: 30px; }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #444;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--nike-border);
            border-radius: 0;
            font-size: 1rem;
            font-weight: 600;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus { border-color: var(--nike-black); }

        .file-upload-wrapper {
            border: 2px dashed var(--nike-border);
            padding: 40px;
            text-align: center;
            position: relative;
            cursor: pointer;
            transition: 0.3s;
        }

        .file-upload-wrapper:hover { border-color: var(--nike-orange); background: #fffaf7; }

        input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-info { font-size: 11px; font-weight: 700; color: #aaa; text-transform: uppercase; margin-top: 10px; }

        .btn-container { display: flex; align-items: center; gap: 25px; margin-top: 50px; }

        .btn-submit {
            flex: 2;
            background: var(--nike-black);
            color: white;
            border: none;
            padding: 20px;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: var(--nike-orange);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 107, 0, 0.2);
        }

        .btn-cancel {
            flex: 1;
            text-align: center;
            color: #888;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.2s;
        }

        .btn-cancel:hover { color: var(--nike-black); }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="../user/regular_dashboard.php" class="logo">THEVAULT<span>HUB</span>.</a>
        <div style="font-size: 10px; font-weight: 800; color: #ccc;">PORTAL // SUBMISSION_STAGE</div>
    </nav>

    <div class="container">
        <div class="form-card">
            <div class="header-box">
                <h2>Product Request</h2>
                <p>Register new gear to the digital catalog</p>
            </div>

            <form action="../actions/process_request.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Shoe Designation (Model Name)</label>
                    <input type="text" name="item_name" placeholder="E.G. AIR MAX 270" required>
                </div>

                <div class="form-group">
                    <label>Division (Category)</label>
                    <select name="category" required>
                        <option value="" disabled selected>Select Division</option>
                        <option value="Men">Men's Performance</option>
                        <option value="Women">Women's Performance</option>
                        <option value="Kids">Young Athletes</option>
                    </select>
                </div>

                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Expected MSRP (₱)</label>
                        <input type="number" step="0.01" name="price" placeholder="0.00" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Initial Units (Stock)</label>
                        <input type="number" name="stock" placeholder="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Visual Asset (Photo)</label>
                    <div class="file-upload-wrapper">
                        <div style="font-size: 24px; margin-bottom: 10px;">📤</div>
                        <div style="font-size: 12px; font-weight: 900; text-transform: uppercase;">Click to upload image</div>
                        <p class="file-info">High-resolution JPG or PNG preferred</p>
                        <input type="file" name="photo" accept="image/*" required id="photoInput">
                    </div>
                    <div id="file-chosen" style="margin-top: 10px; font-size: 10px; font-weight: 800; color: var(--nike-orange);"></div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn-submit">Submit to Admin</button>
                    <a href="regular_dashboard.php" class="btn-cancel">Return to Shop</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const photoInput = document.getElementById('photoInput');
        const fileChosen = document.getElementById('file-chosen');

        photoInput.addEventListener('change', function(){
            if(this.files[0]) {
                fileChosen.textContent = "READY FOR UPLOAD: " + this.files[0].name.toUpperCase();
            }
        })
    </script>

</body>
</html>