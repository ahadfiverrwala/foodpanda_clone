<?php 
include 'db.php'; 
session_start(); 

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user']['id'];

// Get cart items and place order
$items = $conn->query("SELECT item_id FROM cart WHERE user_id=$uid");

if($items && $items->num_rows > 0) {
    while($i = $items->fetch_assoc()){
        $conn->query("INSERT INTO orders(user_id, item_id, status) VALUES($uid, {$i['item_id']}, 'Preparing')");
    }
    $conn->query("DELETE FROM cart WHERE user_id=$uid");
    echo "<script>alert('Order placed successfully!'); window.location.href='order_history.php';</script>";
} else {
    echo "<script>alert('Your cart is empty!'); window.location.href='dashboard.php';</script>";
}
?>
