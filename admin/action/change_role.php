<?php
require_once '../../conn.php';

$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($userId <= 0 || !in_array($action, ['add', 'remove'])) {
    header('Location: ../users.php');
    exit;
}

if ($action == 'add') {
    $sql = "UPDATE users SET isadmin = 1 WHERE id = $userId";
} elseif ($action == 'remove') {
    $sql = "UPDATE users SET isadmin = 0 WHERE id = $userId";
}

if ($conn->query($sql) === TRUE) {
    header('Location: ../users.php');
} else {
    echo "Operation failed: " . $conn->error;
}

$conn->close();
?>
