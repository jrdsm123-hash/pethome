<?php
require_once '../../conn.php';
session_start();

$replyId = intval($_POST['reply_id']);
$isAdmin = $_SESSION['isadmin'];
$currentUserId = $_SESSION['user_id'];

$checkQuery = "SELECT user_id FROM message_replies WHERE id = ?";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param('i', $replyId);
$stmt->execute();
$result = $stmt->get_result();
$reply = $result->fetch_assoc();

if ($reply['user_id'] == $currentUserId || $isAdmin) {
    $deleteReplyQuery = "DELETE FROM message_replies WHERE id = ?";
    $stmt = $conn->prepare($deleteReplyQuery);
    $stmt->bind_param('i', $replyId);
    $stmt->execute();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'No permission']);
}

$stmt->close();
$conn->close();
?>
