<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['item_id']) && isset($_POST['rid'])) {
    $user_id = $_SESSION['user']['id'];
    $item_id = intval($_POST['item_id']);
    $rid = intval($_POST['rid']);

    // Check if item already exists in the cart
    $check = $conn->prepare("SELECT id FROM cart WHERE user_id = ? AND item_id = ?");
    $check->bind_param("ii", $user_id, $item_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 0) {
        $insert = $conn->prepare("INSERT INTO cart (user_id, item_id) VALUES (?, ?)");
        $insert->bind_param("ii", $user_id, $item_id);
        $insert->execute();
        
        // Get item name for success message
        $item_query = $conn->prepare("SELECT item_name FROM menu WHERE id = ?");
        $item_query->bind_param("i", $item_id);
        $item_query->execute();
        $item_result = $item_query->get_result();
        $item_name = $item_result->fetch_assoc()['item_name'];
        
        echo "<script>
            alert('🎉 " . htmlspecialchars($item_name) . " added to your VIP cart successfully!');
            window.location.href='menu.php?rid=" . $rid . "';
        </script>";
    } else {
        echo "<script>
            alert('ℹ️ This item is already in your cart!');
            window.location.href='menu.php?rid=" . $rid . "';
        </script>";
    }
    exit;
} else {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Error | FoodPanda VIP</title>
        <style>
            body { 
                font-family: 'Inter', sans-serif; 
                background: linear-gradient(135deg, #667eea, #764ba2); 
                min-height: 100vh; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                margin: 0; 
            }
            .error-container { 
                background: white; 
                padding: 40px; 
                border-radius: 20px; 
                text-align: center; 
                box-shadow: 0 20px 60px rgba(0,0,0,0.1); 
            }
            .error-icon { font-size: 60px; margin-bottom: 20px; }
            .error-title { font-size: 24px; color: #1e293b; margin-bottom: 10px; }
            .error-message { color: #64748b; margin-bottom: 30px; }
            .back-btn { 
                background: linear-gradient(135deg, #667eea, #764ba2); 
                color: white; 
                padding: 12px 24px; 
                border: none; 
                border-radius: 12px; 
                cursor: pointer; 
                text-decoration: none; 
                display: inline-block; 
            }
        </style>
    </head>
    <body>
        <div class='error-container'>
            <div class='error-icon'>❌</div>
            <h2 class='error-title'>Invalid Request</h2>
            <p class='error-message'>Something went wrong. Please try again.</p>
            <a href='dashboard.php' class='back-btn'>🏠 Back to Home</a>
        </div>
    </body>
    </html>";
}
?>
