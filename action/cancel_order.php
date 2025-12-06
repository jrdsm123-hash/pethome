<?php
session_start();

require_once '../conn.php';

$response = array('success' => false);


$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

if ($order_id > 0 && $product_id > 0) {
   
    $order_sql = "SELECT quantity FROM orders WHERE id = $order_id";
    $order_result = $conn->query($order_sql);

    if ($order_result->num_rows > 0) {
        $order = $order_result->fetch_assoc();
        $quantity = intval($order['quantity']);

   
        $delete_sql = "DELETE FROM orders WHERE id = $order_id";
        if ($conn->query($delete_sql) === TRUE) {
         
            $update_stock_sql = "UPDATE products SET stock = stock + $quantity WHERE id = $product_id";
            if ($conn->query($update_stock_sql) === TRUE) {
                $response['success'] = true;
            }
        }
    }
}

$conn->close();
echo json_encode($response); 
?>
