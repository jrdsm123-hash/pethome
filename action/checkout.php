<?php
session_start();

require_once '../conn.php';


$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

if ($user_id <= 0) {
    echo "<script>alert('Please log in first'); window.location.href = '../login.php';</script>";
    exit();
}


$cart_sql = "SELECT ci.product_id, ci.quantity, ci.total_amount, p.price 
             FROM cart_items ci 
             JOIN products p ON ci.product_id = p.id 
             WHERE ci.user_id = $user_id";
$cart_result = $conn->query($cart_sql);

if ($cart_result->num_rows == 0) {
    echo "<script>alert('Your shopping cart is empty'); window.location.href = '../cart.php';</script>";
    exit();
}


function generateOrderNumber() {
    return 'ORD' . strtoupper(uniqid());
}

$cart_items = [];
$total_amount = 0;

while ($row = $cart_result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_amount += $row['total_amount'];
}


foreach ($cart_items as $item) {
    $product_id = $item['product_id'];
    $quantity = $item['quantity'];
    $order_number = generateOrderNumber();  

    $order_sql = "INSERT INTO orders (user_id, order_number, product_id, quantity, total_amount, payment_status, created_at) 
                  VALUES ($user_id, '$order_number', $product_id, $quantity, $total_amount, 'unpaid', NOW())";
    $conn->query($order_sql);

   
    $update_stock_sql = "UPDATE products SET stock = stock - $quantity WHERE id = $product_id";
    $conn->query($update_stock_sql);
}


$clear_cart_sql = "DELETE FROM cart_items WHERE user_id = $user_id";
$conn->query($clear_cart_sql);


echo "<script>alert('Payment successful! Your order has been created.'); window.location.href = '../orders.php';</script>";

$conn->close();
?>
