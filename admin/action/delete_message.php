<?php
require_once '../../conn.php';
session_start();

$messageId = intval($_POST['message_id']);
$isAdmin = $_SESSION['isadmin'];

if ($isAdmin) {
    $deleteRepliesQuery = "DELETE FROM message_replies WHERE message_id = ?";
    $stmt = $conn->prepare($deleteRepliesQuery);
    $stmt->bind_param('i', $messageId);
    $stmt->execute();

    $deleteMessageQuery = "DELETE FROM message WHERE id = ?";
    $stmt = $conn->prepare($deleteMessageQuery);
    $stmt->bind_param('i', $messageId);
    $stmt->execute();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'No permission']);
}

$stmt->close();
$conn->close();
?>
