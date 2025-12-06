<?php
require_once '../conn.php';

session_start();
$userId = $_SESSION['user_id'];

$oldPassword = isset($_POST['oldpassword']) ? trim($_POST['oldpassword']) : '';
$newPassword = isset($_POST['password']) ? trim($_POST['password']) : '';
$confirmPassword = isset($_POST['confirm']) ? trim($_POST['confirm']) : '';

$sql = "SELECT password FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($currentHashedPassword);
$stmt->fetch();
$stmt->close();

if (!password_verify($oldPassword, $currentHashedPassword)) {
    echo "<script>alert('The original password is incorrect');window.location.href = '../password.php';</script>";
    exit();
}

$newHashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

$sql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $newHashedPassword, $userId);

if ($stmt->execute()) {
    echo "<script>alert('Password changed successfully'); window.location.href = '../password.php';</script>";
} else {
    echo "<script>alert('Failed to change password, please try again later');window.location.href = '../password.php';</script>";
}

$stmt->close();
$conn->close();
?>
