<?php
include 'db.php';
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");

if(!isset($_GET['rid'])) {
    echo "Restaurant not found!";
    exit;
}

$rid = $_GET['rid'];
$restaurant = $conn->query("SELECT * FROM restaurants WHERE id = $rid")->fetch_assoc();
$items = $conn->query("SELECT * FROM menu WHERE restaurant_id = $rid");
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($restaurant['name']); ?> | VIP Menu</title>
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
        }
        
        .topbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .restaurant-header {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .restaurant-avatar {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            object-fit: cover;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border: 3px solid rgba(255, 255, 255, 0.8);
        }
        
        .restaurant-info h2 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 5px;
        }
        
        .restaurant-meta {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .nav-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        
        .nav-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }
        
        .nav-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }
        
        .nav-btn:hover::before {
            left: 100%;
        }
        
        .nav-btn.primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .nav-btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .nav-btn.secondary {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .nav-btn.secondary:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }
        
        .nav-btn.danger {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        
        .nav-btn.danger:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 30px;
        }
        
        .menu-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 40px 20px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        
        .menu-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 25px 25px 0 0;
        }
        
        .menu-title {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .menu-subtitle {
            font-size: 18px;
            color: #64748b;
            font-weight: 500;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }
        
        .menu-item {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transform-style: preserve-3d;
        }
        
        .menu-item:hover {
            transform: translateY(-15px) rotateX(5deg);
            box-shadow: 0 40px 80px rgba(0,0,0,0.2);
        }
        
        .item-image-container {
            position: relative;
            overflow: hidden;
            height: 220px;
        }
        
        .item-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s ease;
        }
        
        .menu-item:hover .item-image {
            transform: scale(1.1);
        }
        
        .item-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.7) 100%);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .menu-item:hover .item-overlay {
            opacity: 1;
        }
        
        .item-content {
            padding: 25px;
            position: relative;
        }
        
        .item-name {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
            line-height: 1.3;
        }
        
        .item-description {
            font-size: 14px;
            color: #64748b;
            font-weight: 400;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .item-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        
        .item-price {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .add-to-cart-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }
        
        .add-to-cart-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }
        
        .add-to-cart-btn:hover::before {
            left: 100%;
        }
        
        .add-to-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .add-to-cart-btn:active {
            transform: scale(0.95);
        }
        
        .empty-menu {
            text-align: center;
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        
        .empty-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .empty-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }
        
        .empty-subtitle {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 30px;
        }
        
        .back-to-dashboard {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 15px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .back-to-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        @media (max-width: 1024px) {
            .container {
                padding: 30px 20px;
            }
            
            .menu-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .topbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }
            
            .restaurant-header {
                text-align: center;
            }
            
            .nav-buttons {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .menu-title {
                font-size: 28px;
            }
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
            
            .menu-item {
                transform-style: initial;
            }
            
            .menu-item:hover {
                transform: translateY(-5px);
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 20px 15px;
            }
            
            .menu-header {
                padding: 30px 15px;
            }
            
            .item-content {
                padding: 20px;
            }
            
            .item-footer {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .add-to-cart-btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="restaurant-header">
        <?php 
        $res_img = !empty($restaurant['image']) ? $restaurant['image'] : 'https://source.unsplash.com/400x300/?restaurant,' . urlencode($restaurant['name']);
        ?>
        <img src="<?php echo $res_img; ?>" alt="Restaurant" class="restaurant-avatar">
        <div class="restaurant-info">
            <h2><?php echo htmlspecialchars($restaurant['name']); ?></h2>
            <div class="restaurant-meta">
                <span>🍽️ <?php echo htmlspecialchars($restaurant['cuisine']); ?></span>
                <span>⭐ <?php echo $restaurant['rating']; ?></span>
                <span>⏱️ <?php echo $restaurant['delivery_time']; ?> mins</span>
            </div>
        </div>
    </div>
    <div class="nav-buttons">
        <button class="nav-btn secondary" onclick="location.href='dashboard.php'">
            <span>🏠</span>
            <span>Home</span>
        </button>
        <button class="nav-btn primary" onclick="location.href='cart.php'">
            <span>🛒</span>
            <span>Cart</span>
        </button>
        <button class="nav-btn danger" onclick="location.href='logout.php'">
            <span>🚪</span>
            <span>Logout</span>
        </button>
    </div>
</div>

<div class="container">
    <div class="menu-header">
        <h1 class="menu-title">Delicious Menu Collection</h1>
        <p class="menu-subtitle">Handpicked dishes crafted with premium ingredients just for you</p>
    </div>
    
    <div class="menu-grid">
        <?php
        $hasItems = false;
        while($item = $items->fetch_assoc()){
            $hasItems = true;
            $img = !empty($item['image']) ? $item['image'] : 'https://source.unsplash.com/400x300/?' . urlencode($item['item_name']);
            
            echo "<div class='menu-item'>";
            echo "<div class='item-image-container'>";
            echo "<img src='$img' alt='Food' class='item-image'>";
            echo "<div class='item-overlay'></div>";
            echo "</div>";
            echo "<div class='item-content'>";
            echo "<h3 class='item-name'>" . htmlspecialchars($item['item_name']) . "</h3>";
            echo "<p class='item-description'>Fresh and delicious, prepared with premium ingredients for the perfect taste experience.</p>";
            echo "<div class='item-footer'>";
            echo "<div class='item-price'>Rs " . number_format($item['price']) . "</div>";
            echo "<form method='POST' action='add_to_cart.php' style='margin: 0;'>";
            echo "<input type='hidden' name='item_id' value='{$item['id']}'>";
            echo "<input type='hidden' name='rid' value='{$rid}'>";
            echo "<button type='submit' class='add-to-cart-btn'>";
            echo "<span>🛒</span>";
            echo "<span>Add to Cart</span>";
            echo "</button>";
            echo "</form>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
        }
        
        if (!$hasItems) {
            echo "<div class='empty-menu'>";
            echo "<div class='empty-icon'>🍽️</div>";
            echo "<h3 class='empty-title'>Menu Coming Soon</h3>";
            echo "<p class='empty-subtitle'>This restaurant is preparing amazing dishes for you!</p>";
            echo "<a href='dashboard.php' class='back-to-dashboard'>";
            echo "<span>🏠</span>";
            echo "<span>Back to Restaurants</span>";
            echo "</a>";
            echo "</div>";
        }
        ?>
    </div>
</div>

</body>
</html>
