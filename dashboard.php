<?php
include 'db.php';
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | FoodPanda Clone</title>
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
        
        .brand-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .brand-logo {
            font-size: 32px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .brand-info h2 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 2px;
        }
        
        .user-welcome {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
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
        
        .welcome-section {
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
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 25px 25px 0 0;
        }
        
        .welcome-title {
            font-size: 48px;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .welcome-subtitle {
            font-size: 18px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }
        
        .restaurants-section {
            margin-top: 50px;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .section-title {
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }
        
        .section-subtitle {
            font-size: 16px;
            color: #64748b;
            font-weight: 500;
        }
        
        .restaurants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .restaurant-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .restaurant-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 80px rgba(0,0,0,0.15);
        }
        
        .restaurant-header {
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
        }
        
        .restaurant-image {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            object-fit: cover;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .restaurant-card:hover .restaurant-image {
            transform: scale(1.1);
        }
        
        .restaurant-info h3 {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }
        
        .restaurant-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .items-showcase {
            padding: 0 25px 25px;
        }
        
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .item-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .item-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .item-image {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        
        .item-card:hover .item-image {
            transform: scale(1.05);
        }
        
        .item-name {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 5px;
        }
        
        .item-price {
            font-size: 14px;
            font-weight: 700;
            color: #667eea;
        }
        
        .view-menu-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 15px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .view-menu-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }
        
        .view-menu-btn:hover::before {
            left: 100%;
        }
        
        .view-menu-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        @media (max-width: 1024px) {
            .container {
                padding: 30px 20px;
            }
            
            .restaurants-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 20px;
            }
            
            .welcome-title {
                font-size: 36px;
            }
        }
        
        @media (max-width: 768px) {
            .topbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-buttons {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .welcome-title {
                font-size: 28px;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .restaurants-grid {
                grid-template-columns: 1fr;
            }
            
            .restaurant-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .items-grid {
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 20px 15px;
            }
            
            .welcome-section {
                padding: 30px 15px;
            }
            
            .restaurant-card {
                border-radius: 20px;
            }
            
            .restaurant-header {
                padding: 20px;
            }
            
            .items-showcase {
                padding: 0 20px 20px;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand-section">
        <div class="brand-logo">🍔</div>
        <div class="brand-info">
            <h2>FoodPanda VIP</h2>
            <div class="user-welcome">Welcome back, <?php echo htmlspecialchars($_SESSION['user']['username']); ?>! 👋</div>
        </div>
    </div>
    <div class="nav-buttons">
        <button class="nav-btn primary" onclick="location.href='cart.php'">
            <span>🛒</span>
            <span>Cart</span>
        </button>
        <button class="nav-btn secondary" onclick="location.href='order_history.php'">
            <span>📜</span>
            <span>Orders</span>
        </button>
        <button class="nav-btn danger" onclick="location.href='logout.php'">
            <span>🚪</span>
            <span>Logout</span>
        </button>
    </div>
</div>

<div class="container">
    <div class="welcome-section">
        <h1 class="welcome-title">Delicious Food Awaits</h1>
        <p class="welcome-subtitle">Discover premium restaurants and exclusive dishes from our VIP collection</p>
        
        <div class="stats-grid">
            <?php
            $total_restaurants = $conn->query("SELECT COUNT(*) as count FROM restaurants")->fetch_assoc()['count'];
            $total_items = $conn->query("SELECT COUNT(*) as count FROM menu")->fetch_assoc()['count'];
            $user_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE user_id = {$_SESSION['user']['id']}")->fetch_assoc()['count'];
            ?>
            <div class="stat-card">
                <div class="stat-icon">🏪</div>
                <div class="stat-value"><?php echo $total_restaurants; ?></div>
                <div class="stat-label">Premium Restaurants</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🍽️</div>
                <div class="stat-value"><?php echo $total_items; ?></div>
                <div class="stat-label">Delicious Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-value"><?php echo $user_orders; ?></div>
                <div class="stat-label">Your Orders</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⚡</div>
                <div class="stat-value">30min</div>
                <div class="stat-label">Fast Delivery</div>
            </div>
        </div>
    </div>
    
    <div class="restaurants-section">
        <div class="section-header">
            <h2 class="section-title">Featured Restaurants</h2>
            <p class="section-subtitle">Handpicked restaurants offering the finest culinary experiences</p>
        </div>
        
        <div class="restaurants-grid">
            <?php
            $restaurants = $conn->query("SELECT * FROM restaurants");
            while($r = $restaurants->fetch_assoc()){
                $res_id = $r['id'];
                $res_img = !empty($r['image']) ? $r['image'] : 'https://source.unsplash.com/400x300/?restaurant,' . urlencode($r['name']);
                
                echo "<div class='restaurant-card'>";
                echo "<div class='restaurant-header'>";
                echo "<img src='$res_img' alt='Restaurant' class='restaurant-image'>";
                echo "<div class='restaurant-info'>";
                echo "<h3>" . htmlspecialchars($r['name']) . "</h3>";
                echo "<div class='restaurant-meta'>";
                echo "<span class='meta-item'>🍽️ " . htmlspecialchars($r['cuisine']) . "</span>";
                echo "<span class='meta-item'>⭐ " . $r['rating'] . "</span>";
                echo "<span class='meta-item'>⏱️ " . $r['delivery_time'] . " mins</span>";
                echo "</div></div></div>";

                // Fetch food items from menu
                $items = $conn->query("SELECT * FROM menu WHERE restaurant_id = $res_id LIMIT 4");
                echo "<div class='items-showcase'>";
                echo "<div class='items-grid'>";
                while($item = $items->fetch_assoc()){
                    $item_img = !empty($item['image']) ? $item['image'] : 'https://source.unsplash.com/300x200/?' . urlencode($item['item_name']);
                    echo "<div class='item-card'>";
                    echo "<img src='$item_img' alt='Item' class='item-image'>";
                    echo "<div class='item-name'>" . htmlspecialchars($item['item_name']) . "</div>";
                    echo "<div class='item-price'>Rs " . number_format($item['price']) . "</div>";
                    echo "</div>";
                }
                echo "</div>";
                echo "<button class='view-menu-btn' onclick=\"location.href='menu.php?rid=$res_id'\">🍽️ View Full Menu</button>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
