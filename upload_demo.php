<?php
include 'db.php';
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");

// Handle image upload
if(isset($_POST['upload_image'])) {
    $item_id = $_POST['item_id'];
    $target_dir = "food_images/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($_FILES["food_image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is actual image
    if(isset($_POST["submit"])) {
        $check = getimagesize($_FILES["food_image"]["tmp_name"]);
        if($check !== false) {
            if (move_uploaded_file($_FILES["food_image"]["tmp_name"], $target_file)) {
                // Update database with image path
                $conn->query("UPDATE menu SET image = '$target_file' WHERE id = $item_id");
                echo "<script>alert('Image uploaded successfully!'); window.location.href='dashboard.php';</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Food Images | FoodPanda VIP</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #1a202c;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .title {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #64748b;
            font-size: 16px;
        }
        
        .upload-form {
            background: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1e293b;
        }
        
        select, input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
        }
        
        .upload-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .food-item {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
        }
        
        .food-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .food-name {
            font-weight: 600;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">🍽️ Food Image Manager</h1>
            <p class="subtitle">Upload beautiful images for your menu items</p>
        </div>
        
        <div class="upload-form">
            <h3>Upload New Image</h3>
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Select Food Item:</label>
                    <select name="item_id" required>
                        <option value="">Choose an item...</option>
                        <?php
                        $items = $conn->query("SELECT id, item_name FROM menu");
                        while($item = $items->fetch_assoc()) {
                            echo "<option value='{$item['id']}'>{$item['item_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Choose Image File:</label>
                    <input type="file" name="food_image" accept="image/*" required>
                </div>
                
                <button type="submit" name="upload_image" class="upload-btn">
                    📸 Upload Image
                </button>
            </form>
        </div>
        
        <h3>Current Menu Items</h3>
        <div class="food-grid">
            <?php
            $all_items = $conn->query("SELECT * FROM menu");
            while($item = $all_items->fetch_assoc()) {
                $img = !empty($item['image']) ? $item['image'] : 'https://source.unsplash.com/300x200/?' . urlencode($item['item_name']);
                echo "<div class='food-item'>";
                echo "<img src='$img' alt='Food' class='food-image'>";
                echo "<div class='food-name'>{$item['item_name']}</div>";
                echo "</div>";
            }
            ?>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="dashboard.php" style="background: #6b7280; color: white; padding: 12px 24px; border-radius: 10px; text-decoration: none; font-weight: 600;">
                🏠 Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>
