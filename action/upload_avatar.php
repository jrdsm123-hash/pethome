<?php

require_once '../conn.php'; 


if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
    echo "<script>alert('File upload failed'); window.location.href = '../avatar.php';</script>";
    exit;
}

$file = $_FILES['avatar'];
$fileName = basename($file['name']);
$fileTmpPath = $file['tmp_name'];
$fileSize = $file['size'];
$fileType = $file['type'];

$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($fileType, $allowedTypes)) {
    echo "<script>alert('Unsupported file type'); window.location.href = '../avatar.php';</script>";
    exit;
}

$uniqueFileName = uniqid('avatar_', true) . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
$uploadPath = '../uploads/avatar/' . $uniqueFileName;

if (move_uploaded_file($fileTmpPath, $uploadPath)) {

    session_start();
    $userId = $_SESSION['user_id'];

    $sql = "UPDATE users SET avatar = 'uploads/avatar/$uniqueFileName' WHERE id = $userId";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Profile picture uploaded successfully'); window.location.href = '../avatar.php';</script>";
    } else {
        echo "<script>alert('Database update failed'); window.location.href = '../avatar.php';</script>";
    }
} else {
    echo "<script>alert('File move failed'); window.location.href = '../avatar.php';</script>";
}

$conn->close();
?>
