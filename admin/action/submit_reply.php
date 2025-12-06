<?php
require_once '../../conn.php';
session_start(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $messageId = isset($_POST['message_id']) ? intval($_POST['message_id']) : 0;
    $userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $replyContent = isset($_POST['reply_content']) ? trim($_POST['reply_content']) : '';

    if ($messageId > 0 && $userId > 0 && !empty($replyContent)) {
        $stmt = $conn->prepare("INSERT INTO message_replies (message_id, user_id, reply_content, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $messageId, $userId, $replyContent);

        if ($stmt->execute()) {

            echo "<script>alert('Reply submitted successfully!'); window.location.href = '../messages.php';</script>";
            exit;
        } else {
            echo "<script>alert('Failed to submit the reply, please try again.'); window.location.href = '../messages.php';</script>";
            exit;
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('The submitted data is incomplete, please check.'); window.location.href = '../messages.php';</script>";
        exit;
    }
}

$conn->close();
exit;
