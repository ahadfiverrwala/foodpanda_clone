<?php 
include 'db.php'; 
session_start(); 
if(!isset($_SESSION['user'])) header("Location: login.php");

$order_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$uid = $_SESSION['user']['id'];

// Get specific order or all orders
if($order_id) {
    $order_query = "SELECT orders.id, menu.item_name, orders.status, orders.created_at, restaurants.name as restaurant_name 
                    FROM orders 
                    JOIN menu ON orders.item_id = menu.id 
                    JOIN restaurants ON menu.restaurant_id = restaurants.id 
                    WHERE orders.id = $order_id AND orders.user_id = $uid";
    $order_result = $conn->query($order_query);
    $order = $order_result ? $order_result->fetch_assoc() : null;
} else {
    $order = null;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Track Order | FoodPanda VIP</title>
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
            animation: tracking 2s infinite;
        }
        
        @keyframes tracking {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.05) rotate(5deg); }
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
        
        .track-subtitle {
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 30px;
        }
        
        .track-header {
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
        
        .track-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 25px 25px 0 0;
        }
        
        .track-title {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .track-description {
            font-size: 18px;
            color: #64748b;
            font-weight: 500;
        }
        
        .order-details {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 30px;
        }
        
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .info-item {
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        
        .info-item:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.8);
        }
        
        .info-icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .info-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .tracking-progress {
            margin-top: 40px;
        }
        
        .progress-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 40px 0;
        }
        
        .progress-line {
            position: absolute;
            top: 30px;
            left: 60px;
            right: 60px;
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            z-index: 1;
        }
        
        .progress-line-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            transition: width 1s ease;
        }
        
        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
            flex: 1;
            max-width: 120px;
        }
        
        .step-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .step-circle.completed {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }
        
        .step-circle.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            animation: pulse-glow 2s infinite;
        }
        
        .step-circle.pending {
            background: #e2e8f0;
            color: #94a3b8;
            border: 3px solid white;
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4); }
            50% { box-shadow: 0 8px 35px rgba(102, 126, 234, 0.6); }
        }
        
        .step-title {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            text-align: center;
            margin-bottom: 5px;
        }
        
        .step-time {
            font-size: 12px;
            color: #64748b;
            text-align: center;
        }
        
        .delivery-info {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            text-align: center;
        }
        
        .delivery-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
        }
        
        .estimated-time {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }
        
        .delivery-note {
            font-size: 14px;
            color: #64748b;
        }
        
        .all-orders {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        
        .orders-grid {
            display: grid;
            gap: 20px;
            margin-top: 20px;
        }
        
        .order-item {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .order-item:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.9);
        }
        
        .order-name {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .status-preparing {
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: white;
        }
        
        .status-delivered {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        @media (max-width: 768px) {
            .topbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }
            
            .container {
                padding: 30px 20px;
            }
            
            .order-details {
                padding: 30px 20px;
            }
            
            .progress-steps {
                flex-direction: column;
                gap: 30px;
            }
            
            .progress-line {
                display: none;
            }
            
            .order-info {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="brand-section">
        <div class="brand-logo">📍</div>
        <div class="brand-info">
            <h2>Track Order</h2>
            <div class="track-subtitle">Real-time order tracking</div>
        </div>
    </div>
    <div class="nav-buttons">
        <button class="nav-btn secondary" onclick="location.href='order_history.php'">
            <span>📜</span>
            <span>All Orders</span>
        </button>
        <button class="nav-btn secondary" onclick="location.href='dashboard.php'">
            <span>🏠</span>
            <span>Home</span>
        </button>
        <button class="nav-btn danger" onclick="location.href='logout.php'">
            <span>🚪</span>
            <span>Logout</span>
        </button>
    </div>
</div>

<div class="container">
    <div class="track-header">
        <h1 class="track-title">Order Tracking</h1>
        <p class="track-description">Watch your delicious food journey from kitchen to your doorstep</p>
    </div>
    
    <?php if($order): ?>
        <div class="order-details">
            <div class="order-info">
                <div class="info-item">
                    <div class="info-icon">🍽️</div>
                    <div class="info-label">Order Item</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['item_name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-icon">🏪</div>
                    <div class="info-label">Restaurant</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['restaurant_name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-icon">🆔</div>
                    <div class="info-label">Order ID</div>
                    <div class="info-value">#<?php echo $order['id']; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-icon">📅</div>
                    <div class="info-label">Order Time</div>
                    <div class="info-value"><?php echo $order['created_at'] ? date('M j, g:i A', strtotime($order['created_at'])) : 'Just now'; ?></div>
                </div>
            </div>
            
            <div class="tracking-progress">
                <h3 class="progress-title">Order Progress</h3>
                <div class="progress-steps">
                    <div class="progress-line">
                        <div class="progress-line-fill" style="width: <?php 
                            echo strtolower($order['status']) == 'preparing' ? '33%' : 
                                (strtolower($order['status']) == 'delivered' ? '100%' : '0%'); 
                        ?>"></div>
                    </div>
                    
                    <div class="progress-step">
                        <div class="step-circle completed">📋</div>
                        <div class="step-title">Order Placed</div>
                        <div class="step-time">Completed</div>
                    </div>
                    
                    <div class="progress-step">
                        <div class="step-circle <?php echo strtolower($order['status']) == 'preparing' ? 'active' : (strtolower($order['status']) == 'delivered' ? 'completed' : 'pending'); ?>">
                            👨‍🍳
                        </div>
                        <div class="step-title">Preparing</div>
                        <div class="step-time"><?php echo strtolower($order['status']) == 'preparing' ? 'In Progress' : (strtolower($order['status']) == 'delivered' ? 'Completed' : 'Pending'); ?></div>
                    </div>
                    
                    <div class="progress-step">
                        <div class="step-circle <?php echo strtolower($order['status']) == 'delivered' ? 'completed' : 'pending'; ?>">🚚</div>
                        <div class="step-title">On the Way</div>
                        <div class="step-time"><?php echo strtolower($order['status']) == 'delivered' ? 'Completed' : 'Pending'; ?></div>
                    </div>
                    
                    <div class="progress-step">
                        <div class="step-circle <?php echo strtolower($order['status']) == 'delivered' ? 'completed' : 'pending'; ?>">🎉</div>
                        <div class="step-title">Delivered</div>
                        <div class="step-time"><?php echo strtolower($order['status']) == 'delivered' ? 'Completed' : 'Pending'; ?></div>
                    </div>
                </div>
            </div>
            
            <div class="delivery-info">
                <div class="delivery-title">
                    <?php if(strtolower($order['status']) == 'delivered'): ?>
                        🎉 Order Delivered Successfully!
                    <?php elseif(strtolower($order['status']) == 'preparing'): ?>
                        ⏱️ Estimated Delivery Time
                    <?php else: ?>
                        📋 Order Processing
                    <?php endif; ?>
                </div>
                <div class="estimated-time">
                    <?php if(strtolower($order['status']) == 'delivered'): ?>
                        Enjoy! 🍽️
                    <?php elseif(strtolower($order['status']) == 'preparing'): ?>
                        25-30 mins
                    <?php else: ?>
                        Processing...
                    <?php endif; ?>
                </div>
                <div class="delivery-note">
                    <?php if(strtolower($order['status']) == 'delivered'): ?>
                        Thank you for choosing FoodPanda VIP! We hope you enjoyed your meal.
                    <?php elseif(strtolower($order['status']) == 'preparing'): ?>
                        Your delicious food is being prepared with care by our premium chefs.
                    <?php else: ?>
                        We're processing your order and will start preparation soon.
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="all-orders">
            <h3 class="progress-title">All Your Orders</h3>
            <div class="orders-grid">
<?php
                $all_orders = $conn->query("SELECT orders.id, menu.item_name, orders.status FROM orders JOIN menu ON orders.item_id = menu.id WHERE orders.user_id=$uid ORDER BY orders.id DESC");
                
                if($all_orders && $all_orders->num_rows > 0) {
                    while($o = $all_orders->fetch_assoc()){
                        $status_class = strtolower($o['status']) == 'preparing' ? 'status-preparing' : 'status-delivered';
                        echo "<div class='order-item'>";
                        echo "<div class='order-name'>" . htmlspecialchars($o['item_name']) . "</div>";
                        echo "<div>";
                        echo "<span class='status-badge $status_class'>" . htmlspecialchars($o['status']) . "</span>";
                        echo "<a href='track_order.php?id={$o['id']}' style='margin-left: 10px; color: #667eea; text-decoration: none; font-weight: 600;'>Track →</a>";
                        echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<div style='text-align: center; padding: 40px; color: #64748b;'>";
                    echo "<div style='font-size: 60px; margin-bottom: 20px;'>🍽️</div>";
                    echo "<h3>No orders to track yet!</h3>";
                    echo "<p>Place your first order to start tracking.</p>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
