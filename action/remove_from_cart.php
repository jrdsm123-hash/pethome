<?php
session_start();
require_once '../conn.php';

$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

$response = array('success' => false);

if ($user_id > 0 && $product_id > 0) {
 
    $quantity_sql = "SELECT quantity FROM cart_items WHERE user_id = $user_id AND product_id = $product_id";
    $quantity_result = $conn->query($quantity_sql);

    if ($quantity_result->num_rows > 0) {
        $quantity_row = $quantity_result->fetch_assoc();
        $quantity = intval($quantity_row['quantity']);

      
        $update_stock_sql = "UPDATE products SET stock = stock + $quantity WHERE id = $product_id";
        if ($conn->query($update_stock_sql) === TRUE) {
         
            $delete_sql = "DELETE FROM cart_items WHERE user_id = $user_id AND product_id = $product_id";
            if ($conn->query($delete_sql) === TRUE) {
                $response['success'] = true;
            }
        }
    }
}

$conn->close();
echo json_encode($response); 
?>
