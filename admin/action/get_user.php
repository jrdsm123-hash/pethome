<?php
require_once '../../conn.php';

if (isset($_GET['id'])) {
    $userId = intval($_GET['id']);

    $sql = "SELECT * FROM users WHERE id = $userId";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        echo json_encode($user);
    } else {
        echo json_encode(array('error' => 'User does not exist'));
    }
} else {
    echo json_encode(array('error' => 'User ID not provided'));
}

$conn->close();
?>
