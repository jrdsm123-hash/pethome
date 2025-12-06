<?php

require_once '../../conn.php';

$commentId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($commentId <= 0) {
    echo "<script>alert('Invalid comment ID.'); window.location.href = '../comments.php';</script>";
    exit;
}

$sql = "DELETE FROM topic_comments WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param('i', $commentId);
    if ($stmt->execute()) {
        echo "<script>alert('Comment deleted successfully.'); window.location.href = '../comments.php';</script>";
    } else {
        echo "<script>alert('Failed to delete the comment. Please try again later.'); window.location.href = '../comments.php';</script>";
    }
    $stmt->close();
} else {
    echo "<script>alert('Database operation failed, please try again later.'); window.location.href = '../comments.php';</script>";
}

$conn->close();
?>
