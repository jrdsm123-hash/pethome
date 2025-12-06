<?php
require_once '../../conn.php'; 

session_start();
$currentUserId = $_SESSION['user_id'];

$isAdminQuery = "SELECT isadmin FROM users WHERE id = ?";
$stmt = $conn->prepare($isAdminQuery);
$stmt->bind_param('i', $currentUserId);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();
$isAdmin = $userData['isadmin'];
$stmt->close();

if ($isAdmin !== '1') {
    echo "<script>alert('No permission'); window.location.href = '../../logout.php';</script>";
    exit;
}

if (isset($_POST['batch_delete'])) {
    if (!empty($_POST['appointment_ids'])) {
        $appointmentIds = $_POST['appointment_ids'];
        $ids = implode(',', array_map('intval', $appointmentIds)); 

        $deleteQuery = "DELETE FROM appointments WHERE id IN ($ids)";
        if ($conn->query($deleteQuery)) {
            echo "<script>alert('Batch delete successful');window.history.back();</script>";
        } else {
            echo "<script>alert('Batch deletion failed');window.history.back();</script>";
        }
    }
}

if (isset($_POST['clear_all'])) {
    $clearQuery = "DELETE FROM appointments";
    if ($conn->query($clearQuery)) {
        echo "<script>alert('All booking information has been deleted');window.history.back();</script>";
    } else {
        echo "<script>alert('Deletion failed');window.history.back();</script>";
    }
}

$conn->close();
