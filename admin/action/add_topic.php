<?php
require_once '../../conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = isset($_POST['name']) ? $_POST['name'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $content = isset($_POST['content']) ? $_POST['content'] : '';

    if (empty($title) || empty($description) || empty($content)) {
        die('Title, description, and detailed content cannot be empty');
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../uploads/topics/';
        $fileTmpName = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

        $newFileName = uniqid() . '.' . $fileExtension;
        $uploadFile = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpName, $uploadFile)) {

            $imagePath = 'uploads/topics/' . $newFileName;
            $stmt = $conn->prepare("INSERT INTO topics (image_path, title, description, content) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $imagePath, $title, $description, $content);

            if ($stmt->execute()) {
                echo "<script>alert('Published successfully!'); window.location.href = '../topics.php';</script>";
                exit();
            } else {
                echo 'Database insertion failed: ' . $stmt->error;
            }
        } else {
            echo 'Image upload failed';
        }
    } else {
        echo 'Invalid image file';
    }
} else {
    echo 'Invalid request method';
}

$conn->close();
?>
