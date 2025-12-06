<?php

require_once '../conn.php';  

$name = isset($_POST['Name']) ? trim($_POST['Name']) : '';
$phone = isset($_POST['Phone']) ? trim($_POST['Phone']) : '';
$service = isset($_POST['Service']) ? trim($_POST['Service']) : '';

if (empty($name) || empty($phone) || empty($service)) {
    echo "<script>alert('Please fill in all the data.');window.history.back();</script>";
    exit;
}

session_start();
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
if ($user_id === 0) {
    echo "<script>alert('Please log in first.');window.history.back();</script>";
    exit;
}

$sql = "INSERT INTO appointments (user_id, name, phone, service) 
        VALUES ($user_id, '$name', '$phone', '$service')";


if ($conn->query($sql) === TRUE) {
  
    echo "<script>alert('Booking successful!');window.history.back();</script>";
} else {
  
    echo "Error: " . $conn->error;
}

$conn->close();
?>
s