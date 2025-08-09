<?php 
// Start session FIRST before any output
session_start();

// Basic error checking
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php'; 

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user']['id'];

// Handle item removal
if(isset($_GET['remove'])){
    $remove_id = intval($_GET['remove']);
    $conn->query("DELETE FROM cart WHERE id=$remove_id AND user_id=$uid");
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart | FoodPanda</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
            min-height: 100vh;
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
        
        .cart-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .cart-icon {
            font-size: 32px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        .cart-info h2 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }
        
        .cart-subtitle {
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .cart-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .cart-header h2 {
            color: #333;
            font-size: 28px;
            margin: 0;
        }
        
        .cart-item {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 4px solid #ff2e63;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s ease;
        }
        
        .cart-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .item-info {
            flex: 1;
        }
        
        .item-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .item-price {
            font-size: 16px;
            color: #ff2e63;
            font-weight: 700;
        }
        
        .remove-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        
        .remove-btn:hover {
            background: #c0392b;
        }
        
        .total-section {
            background: #f1f3f4;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: center;
        }
        
        .total-amount {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #ff2e63;
            color: white;
        }
        
        .btn-primary:hover {
            background: #e0275d;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px 20px;
        }
        
        .empty-cart h3 {
            color: #666;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .empty-cart p {
            color: #999;
            font-size: 16px;
            margin-bottom: 30px;
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 0 10px;
            }
            
            .cart-content {
                padding: 20px;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="cart-brand">
        <div class="cart-icon">🛒</div>
        <div class="cart-info">
            <h2>VIP Shopping Cart</h2>
            <div class="cart-subtitle">Your premium food selection</div>
        </div>
    </div>
    <div class="nav-buttons">
        <button class="nav-btn secondary" onclick="location.href='dashboard.php'">
            <span>🏠</span>
            <span>Home</span>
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
    <div class="cart-content">
        <div class="cart-header">
            <h2>Your Food Cart</h2>
        </div>
        
        <?php
        // Get cart items with simple query (no quantity needed)
        $query = "SELECT cart.id AS cid, menu.item_name, menu.price 
                  FROM cart 
                  JOIN menu ON cart.item_id = menu.id 
                  WHERE cart.user_id = $uid";
        
        $items = $conn->query($query);
        
        // Debug info (safe after HTML starts)
        if (!$items) {
            echo "<div style='color: red; padding: 20px; background: #ffe6e6; border: 1px solid red; border-radius: 5px; margin: 20px 0;'>";
            echo "<strong>Database Error:</strong> " . $conn->error . "<br>";
            echo "<strong>Query:</strong> " . htmlspecialchars($query) . "<br>";
            echo "Please check if menu and cart tables exist and have proper data.";
            echo "</div>";
        }
        
        $total = 0;
        $item_count = 0;

        if($items && $items->num_rows > 0) {
            while($item = $items->fetch_assoc()){
                $item_count++;
                
                echo "<div class='cart-item'>";
                echo "<div class='item-info'>";
                echo "<div class='item-name'>" . htmlspecialchars($item['item_name']) . "</div>";
                echo "<div class='item-price'>Rs. " . number_format($item['price'], 2) . "</div>";
                echo "</div>";
                echo "<button class='remove-btn' onclick=\"removeItem({$item['cid']})\">🗑️ Remove</button>";
                echo "</div>";
                
                $total += $item['price'];
            }
            
            // Show total and action buttons
            echo "<div class='total-section'>";
            echo "<div class='total-amount'>Total Amount: Rs. " . number_format($total, 2) . "</div>";
            echo "<div class='action-buttons'>";
            echo "<button class='btn btn-primary' onclick=\"location.href='checkout.php'\">🚀 Proceed to Checkout</button>";
            echo "<a href='dashboard.php' class='btn btn-secondary'>🛍️ Continue Shopping</a>";
            echo "</div>";
            echo "</div>";
            
        } else {
            // Empty cart message
            echo "<div class='empty-cart'>";
            echo "<div style='font-size: 80px; margin-bottom: 20px;'>🛒</div>";
            echo "<h3>Your cart is empty!</h3>";
            echo "<p>Looks like you haven't added any delicious items to your cart yet.</p>";
            echo "<a href='dashboard.php' class='btn btn-primary'>🍕 Start Shopping</a>";
            echo "</div>";
        }
        ?>
    </div>
</div>

<script>
function removeItem(cartId) {
    if(confirm('Are you sure you want to remove this item from your cart?')) {
        window.location.href = 'cart.php?remove=' + cartId;
    }
}
</script>

</body>
</html>
