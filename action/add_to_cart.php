<?php

session_start();


require_once '../conn.php';


$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;


$product_sql = "SELECT price, stock FROM products WHERE id = $product_id";
$product_result = $conn->query($product_sql);

if ($product_result->num_rows > 0) {
    $product = $product_result->fetch_assoc();
    $product_price = $product['price'];
    $current_stock = $product['stock'];

    if ($quantity > $current_stock) {
       
        echo 'Insufficient stock';
        exit();
    }

    if ($user_id > 0 && $product_id > 0 && $quantity > 0) {
      
        $check_sql = "SELECT id, quantity FROM cart_items WHERE user_id = $user_id AND product_id = $product_id";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
          
            $row = $check_result->fetch_assoc();
            $new_quantity = $row['quantity'] + $quantity;
            $new_total_amount = $product_price * $new_quantity; 
            $update_sql = "UPDATE cart_items SET quantity = $new_quantity, total_amount = $new_total_amount WHERE user_id = $user_id AND product_id = $product_id";
            $conn->query($update_sql);
        } else {
           
            $total_amount = $product_price * $quantity;
            $insert_sql = "INSERT INTO cart_items (user_id, product_id, quantity, total_amount) VALUES ($user_id, $product_id, $quantity, $total_amount)";
            $conn->query($insert_sql);
        }

        
        $new_stock = $current_stock - $quantity;
        $update_stock_sql = "UPDATE products SET stock = $new_stock WHERE id = $product_id";
        $conn->query($update_stock_sql);

        echo 'Item successfully added to the cart';
    } else {
        echo 'Invalid user or productID';
    }
} else {
    echo 'Product does not exist';
}

$conn->close();
