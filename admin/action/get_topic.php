<?php
require_once '../../conn.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $topicId = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT * FROM topics WHERE id = ?");
    $stmt->bind_param("i", $topicId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $topic = $result->fetch_assoc();
        echo json_encode($topic);
    } else {
        echo json_encode(['error' => 'Topic not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid topic ID']);
}

$conn->close();
?>
