<?php
require_once '../../conn.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $topicId = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT image_path FROM topics WHERE id = ?");
    $stmt->bind_param("i", $topicId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $topic = $result->fetch_assoc();
        $imagePath = $topic['image_path'];

        $stmt = $conn->prepare("DELETE FROM topics WHERE id = ?");
        $stmt->bind_param("i", $topicId);

        if ($stmt->execute()) {
            $fullImagePath = '../../' . $imagePath;
            if (file_exists($fullImagePath)) {
                unlink($fullImagePath);
            }

            echo "<script>alert('Deleted successfully!'); window.location.href = '../topics.php';</script>";
            exit();
        } else {
            echo 'Database deletion failed: ' . $stmt->error;
        }
    } else {
        echo 'Topic not found';
    }
} else {
    echo 'Invalid topic ID';
}

$conn->close();
?>
