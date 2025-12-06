<?php
require_once '../../conn.php';

$topicId = isset($_POST['id']) ? intval($_POST['id']) : 0;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$content = isset($_POST['content']) ? trim($_POST['content']) : '';

$imagePath = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
    $newFileName = uniqid('topic_', true) . '.' . $fileExtension;
    $uploadDir = '../../uploads/topics/';
    $destPath = $uploadDir . $newFileName;
    if (move_uploaded_file($fileTmpPath, $destPath)) {
        $imagePath = 'uploads/topics/' . $newFileName;
    } else {
        echo "<script>alert('File upload failed, please try again.'); window.location.href = '../topics.php';</script>";
        exit;
    }
}

if (empty($imagePath)) {
    $result = $conn->query("SELECT image_path FROM topics WHERE id = $topicId");
    if ($result && $row = $result->fetch_assoc()) {
        $imagePath = $row['image_path'];
    } else {
        echo "<script>alert('The specified topic was not found.'); window.location.href = '../topics.php';</script>";
        exit;
    }
}

$sql = "UPDATE topics SET title = ?, description = ?, content = ?, image_path = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param('ssssi', $title, $description, $content, $imagePath, $topicId);
    if ($stmt->execute()) {
        echo "<script>alert('The topic information has been successfully updated.'); window.location.href = '../topics.php';</script>";
    } else {
        echo "<script>alert('Update failed, please try again.'); window.location.href = '../topics.php';</script>";
    }
    $stmt->close();
} else {
    echo "<script>alert('Failed to prepare SQL statement.'); window.location.href = '../topics.php';</script>";
}

$conn->close();
?>
