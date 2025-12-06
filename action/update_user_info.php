<?php
//session
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('User not logged in'); window.location.href = 'login.php';</script>";
    exit;
}

require_once '../conn.php';

$user_id = $_SESSION['user_id'];
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$real_name = isset($_POST['real_name']) ? trim($_POST['real_name']) : '';
$contact_info = isset($_POST['contact_info']) ? trim($_POST['contact_info']) : '';

$sql = "SELECT id FROM users WHERE username = ? AND id != ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $username, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Username already exists'); window.location.href = '../info.php';</script>";
    exit;
}

$sql = "SELECT id FROM users WHERE contact_info = ? AND id != ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $contact_info, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Contact information already exists'); window.location.href = '../info.php';</script>";
    exit;
}

$sql = "UPDATE users SET username = ?, real_name = ?, contact_info = ?, updated_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $username, $real_name, $contact_info, $user_id);

if ($stmt->execute()) {
    echo "<script>alert('User information updated successfully'); window.location.href = '../info.php';</script>";
} else {
    echo "<script>alert('Failed to update user information'); window.location.href = '../info.php';</script>";
}

$stmt->close();
$conn->close();
?>
