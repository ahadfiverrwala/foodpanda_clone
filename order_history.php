<?php 
include 'db.php'; 
session_start(); 
if(!isset($_SESSION['user'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order History | FoodPanda VIP</title>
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
        
        .order-subtitle {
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 30px;
        }
        
        .page-header {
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
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 25px 25px 0 0;
        }
        
        .page-title {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .page-subtitle {
            font-size: 18px;
            color: #64748b;
            font-weight: 500;
        }
        
        .orders-grid {
            display: grid;
            gap: 25px;
        }
        
        .order-item {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .order-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
        }
        
        .order-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 20px 20px 0 0;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .order-info {
            flex: 1;
        }
        
        .item-name {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }
        
        .order-meta {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .status-preparing {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: white;
        }
        
        .status-delivered {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .status-cancelled {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
        }
        
        .order-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        
        .action-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        
        .btn-track {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .btn-track:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }
        
        .btn-reorder {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        .btn-reorder:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        
        .empty-orders {
            text-align: center;
            padding: 80px 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        
        .empty-icon {
            font-size: 100px;
            margin-bottom: 30px;
            opacity: 0.7;
        }
        
        .empty-title {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
        }
        
        .empty-subtitle {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .start-ordering-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 16px 32px;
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
        
        .start-ordering-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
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
            
            .container {
                padding: 30px 20px;
            }
            
            .page-title {
                font-size: 28px;
            }
            
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .order-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 20px 15px;
            }
            
            .page-header {
                padding: 30px 15px;
            }
            
            .order-item {
                padding: 20px;
            }
            
            .order-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand-section">
        <div class="brand-logo">📜</div>
        <div class="brand-info">
            <h2>Order History</h2>
            <div class="order-subtitle">Track your delicious food journey</div>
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
    <div class="page-header">
        <h1 class="page-title">Your Food Journey</h1>
        <p class="page-subtitle">Track all your premium orders and delicious experiences</p>
    </div>
    
    <div class="orders-grid">
<?php
$uid = $_SESSION['user']['id'];
        $orders = $conn->query("SELECT menu.item_name, orders.status, orders.id as order_id, orders.created_at FROM orders JOIN menu ON orders.item_id = menu.id WHERE orders.user_id=$uid ORDER BY orders.id DESC");
        
        if($orders && $orders->num_rows > 0) {
while($o = $orders->fetch_assoc()){
                // Determine status class and icon
                $status_class = 'status-pending';
                $status_icon = '⏳';
                
                switch(strtolower($o['status'])) {
                    case 'preparing':
                        $status_class = 'status-preparing';
                        $status_icon = '👨‍🍳';
                        break;
                    case 'delivered':
                        $status_class = 'status-delivered';
                        $status_icon = '✅';
                        break;
                    case 'cancelled':
                        $status_class = 'status-cancelled';
                        $status_icon = '❌';
                        break;
                }
                
                echo "<div class='order-item'>";
                echo "<div class='order-header'>";
                echo "<div class='order-info'>";
                echo "<div class='item-name'>" . htmlspecialchars($o['item_name']) . "</div>";
                echo "<div class='order-meta'>";
                echo "<span>🆔 Order #{$o['order_id']}</span>";
                if(!empty($o['created_at'])) {
                    echo "<span>📅 " . date('M j, Y g:i A', strtotime($o['created_at'])) . "</span>";
                }
                echo "<span>🍽️ Premium Quality</span>";
                echo "</div>";
                echo "</div>";
                echo "<div class='status-badge $status_class'>";
                echo "<span>$status_icon</span>";
                echo "<span>" . htmlspecialchars($o['status']) . "</span>";
                echo "</div>";
                echo "</div>";
                
                if($o['status'] != 'cancelled') {
                    echo "<div class='order-actions'>";
                    if($o['status'] == 'preparing') {
                        echo "<a href='track_order.php?id={$o['order_id']}' class='action-btn btn-track'>";
                        echo "<span>📍</span><span>Track Order</span>";
                        echo "</a>";
                    }
                    echo "<button class='action-btn btn-reorder' onclick=\"location.href='dashboard.php'\">";
                    echo "<span>🔄</span><span>Reorder</span>";
                    echo "</button>";
                    echo "</div>";
                }
                
                echo "</div>";
            }
        } else {
            echo "<div class='empty-orders'>";
            echo "<div class='empty-icon'>🍽️</div>";
            echo "<h3 class='empty-title'>No Orders Yet!</h3>";
            echo "<p class='empty-subtitle'>You haven't placed any orders yet.<br>Start exploring our premium restaurants and create your first delicious memory!</p>";
            echo "<a href='dashboard.php' class='start-ordering-btn'>";
            echo "<span>🚀</span>";
            echo "<span>Start Your Food Journey</span>";
            echo "</a>";
            echo "</div>";
        }
        ?>
    </div>
</div>

</body>
</html>
