<?php
session_start();

require_once '../conn.php';

$response = array('success' => false, 'message' => '');

$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;

if ($order_id > 0) {
  
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

  
    $order_sql = "SELECT total_amount, product_id FROM orders WHERE id = $order_id AND user_id = $user_id AND payment_status = 'unpaid'";
    $order_result = $conn->query($order_sql);

    if ($order_result->num_rows > 0) {
        $order = $order_result->fetch_assoc();
        $total_amount = $order['total_amount'];
        $product_id = $order['product_id'];

     
        $update_order_sql = "UPDATE orders SET payment_status = 'paid' WHERE id = $order_id";
        if ($conn->query($update_order_sql) === TRUE) {
            $response['success'] = true;
        } else {
            $response['message'] = 'Unable to update order status';
        }
    } else {
        $response['message'] = 'The order is invalid or has already been paid';
    }
} else {
    $response['message'] = 'Invalid orderID';
}

$conn->close();
echo json_encode($response); 
?>