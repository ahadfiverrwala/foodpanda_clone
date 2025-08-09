<?php
include 'db.php';
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");

$user_id = $_SESSION['user']['id'];
$cart_items = $conn->query("SELECT c.id, c.item_id, m.item_name, m.price FROM cart c JOIN menu m ON c.item_id = m.id WHERE c.user_id = $user_id");

$total = 0;
$items = [];

while ($row = $cart_items->fetch_assoc()) {
    // Always set quantity to 1 since we don't have quantity column
    $row['quantity'] = 1;
    $items[] = $row;
    $total += $row['price'];
}

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($items as $item) {
        $item_id = $item['item_id'];
        $qty = $item['quantity'];
        // Try to insert with quantity, fallback without quantity
        $query = "INSERT INTO orders (user_id, item_id, status) VALUES ($user_id, $item_id, 'Preparing')";
        $conn->query($query);
    }
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
    echo "<script>alert('Order placed successfully! 🎉 Your delicious food is being prepared.'); window.location.href='order_history.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>VIP Checkout | FoodPanda</title>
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
        
        .checkout-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .checkout-icon {
            font-size: 32px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .checkout-info h2 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 2px;
        }
        
        .checkout-subtitle {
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
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 30px;
        }
        
        .checkout-header {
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
        
        .checkout-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            border-radius: 25px 25px 0 0;
        }
        
        .checkout-title {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #1e293b, #475569);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .checkout-description {
            font-size: 18px;
            color: #64748b;
            font-weight: 500;
        }
        
        .order-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .order-item {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 25px;
            margin-bottom: 20px;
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
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }
        
        .item-meta {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .item-price-section {
            text-align: right;
        }
        
        .item-price {
            font-size: 20px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .total-section {
            margin-top: 40px;
            padding: 30px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(102, 126, 234, 0.2);
            text-align: center;
        }
        
        .total-label {
            font-size: 18px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .total-amount {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 30px;
        }
        
        .payment-section {
            margin-top: 40px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .payment-method {
            padding: 20px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .payment-method:hover {
            background: rgba(255, 255, 255, 0.8);
            transform: translateY(-2px);
            border-color: rgba(102, 126, 234, 0.3);
        }
        
        .payment-method.selected {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }
        
        .payment-icon {
            font-size: 24px;
            margin-bottom: 8px;
        }
        
        .payment-name {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
        }
        
        .place-order-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 18px 40px;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .place-order-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }
        
        .place-order-btn:hover::before {
            left: 100%;
        }
        
        .place-order-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
        }
        
        .place-order-btn:active {
            transform: scale(0.98);
        }
        
        .empty-cart {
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
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
        }
        
        .empty-subtitle {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 30px;
        }
        
        .continue-shopping-btn {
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
        
        .continue-shopping-btn:hover {
            transform: translateY(-2px);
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
            
            .checkout-title {
                font-size: 28px;
            }
            
            .order-section {
                padding: 30px 20px;
            }
            
            .order-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 20px 15px;
            }
            
            .checkout-header {
                padding: 30px 15px;
            }
            
            .total-amount {
                font-size: 28px;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="checkout-brand">
        <div class="checkout-icon">🧾</div>
        <div class="checkout-info">
            <h2>VIP Checkout</h2>
            <div class="checkout-subtitle">Complete your premium order</div>
        </div>
    </div>
    <div class="nav-buttons">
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
    <div class="checkout-header">
        <h1 class="checkout-title">Order Summary</h1>
        <p class="checkout-description">Review your items and complete your premium food order</p>
    </div>
    
    <?php if (count($items) == 0): ?>
        <div class="empty-cart">
            <div class="empty-icon">🛒</div>
            <h3 class="empty-title">Your cart is empty!</h3>
            <p class="empty-subtitle">Add some delicious items to your cart before checkout.</p>
            <a href="dashboard.php" class="continue-shopping-btn">
                <span>🍕</span>
                <span>Start Shopping</span>
            </a>
        </div>
    <?php else: ?>
        <div class="order-section">
            <h3 class="section-title">
                <span>📋</span>
                <span>Your Order Items</span>
            </h3>
            
            <?php foreach ($items as $item): ?>
                <div class="order-item">
                    <div class="item-details">
                        <div class="item-name"><?php echo htmlspecialchars($item['item_name']); ?></div>
                        <div class="item-meta">
                            <span>🍽️ Premium Quality</span>
                            <span>📦 Quantity: <?php echo $item['quantity']; ?></span>
                        </div>
                    </div>
                    <div class="item-price-section">
                        <div class="item-price">Rs <?php echo number_format($item['price'] * $item['quantity']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="total-section">
                <div class="total-label">Total Amount</div>
                <div class="total-amount">Rs <?php echo number_format($total); ?></div>
                
                <div class="payment-section">
                    <div class="payment-methods">
                        <div class="payment-method selected">
                            <div class="payment-icon">💳</div>
                            <div class="payment-name">Card</div>
                        </div>
                        <div class="payment-method">
                            <div class="payment-icon">📱</div>
                            <div class="payment-name">Digital</div>
                        </div>
                        <div class="payment-method">
                            <div class="payment-icon">💰</div>
                            <div class="payment-name">Cash</div>
                        </div>
                        <div class="payment-method">
                            <div class="payment-icon">🏦</div>
                            <div class="payment-name">Bank</div>
                        </div>
                    </div>
                    
                    <form method="POST">
                        <button class="place-order-btn" type="submit">
                            <span>🚀</span>
                            <span>Place Order - Rs <?php echo number_format($total); ?></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Payment method selection
document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
        this.classList.add('selected');
    });
});

// Order button animation
document.querySelector('.place-order-btn')?.addEventListener('click', function(e) {
    this.innerHTML = '<span>⏳</span><span>Processing Order...</span>';
    this.disabled = true;
});
</script>

</body>
</html>
