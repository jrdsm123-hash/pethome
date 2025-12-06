<?php

require_once '../../conn.php';

if (isset($_GET['id'])) {
    $userId = intval($_GET['id']);

    $conn->begin_transaction();

    try {
        $sql = "DELETE FROM topic_comments WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();

        $conn->commit();

        echo "<script>alert('Deleted successfully!'); window.location.href = '../users.php';</script>";

    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Failed to delete, please try again.'); window.location.href = '../users.php';</script>";
    }

} else {
    echo "<script>alert('User ID is missing, unable to delete user.'); window.location.href = '../users.php';</script>";
}

$conn->close();
?>
