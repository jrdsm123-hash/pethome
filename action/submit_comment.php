<?php
require_once '../conn.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in first!');window.location.href='../login.php';</script>";
    exit();
}

$topic_id = isset($_POST['topic_id']) ? intval($_POST['topic_id']) : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

if (empty($comment) || $topic_id <= 0) {
    echo "<script>alert('Comment content cannot be empty or the topic ID is invalid!');window.history.back();</script>";
    exit();
}
$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO topic_comments (topic_id, user_id, comment) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $topic_id, $user_id, $comment);

if ($stmt->execute()) {
    echo "<script>alert('Comment submitted successfully!');window.location.href='../topic_detail.php?id=" . $topic_id . "';</script>";
} else {
    echo "<script>alert('Failed to submit comment, please try again!');window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
