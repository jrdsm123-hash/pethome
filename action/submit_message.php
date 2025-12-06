<?php
require_once '../conn.php';
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$contact = isset($_POST['contact']) ? trim($_POST['contact']) : '';
$content = isset($_POST['content']) ? trim($_POST['content']) : '';

if (empty($name) || empty($contact) || empty($content)) {
    echo "<script>alert('Please fill in all the data.');window.history.back();</script>";
    exit;
}

session_start();
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
if ($user_id === 0) {
    echo "<script>alert('Please log in first.');window.history.back();</script>";
    exit;
}
$sql = "INSERT INTO message (user_id, name, contact, content) 
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isss", $user_id, $name, $contact, $content);

if ($stmt->execute()) {

    echo "<script>alert('Message sent successfully!');window.history.back();</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
