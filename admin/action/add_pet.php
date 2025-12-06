<?php

require_once '../../conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $species = isset($_POST['species']) ? $conn->real_escape_string($_POST['species']) : '';
    $breed = isset($_POST['breed']) ? $conn->real_escape_string($_POST['breed']) : '';
    $age = isset($_POST['age']) ? intval($_POST['age']) : 0;
    $gender = isset($_POST['gender']) ? $conn->real_escape_string($_POST['gender']) : '';
    $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : '';


    $imagePath = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileSize = $_FILES['image']['size'];
        $fileType = $_FILES['image']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadFileDir = '../../uploads/pet/';
        $destFilePath = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destFilePath)) {
            $imagePath = 'uploads/pet/' . $newFileName;
        } else {
            echo "<script>alert('Image upload failed, please try again.'); window.location.href = '../pet.php';</script>";
            exit;
        }
    }

    $sql = "INSERT INTO pets (name, species, breed, age, gender, description, image_path, status) 
            VALUES ('$name', '$species', '$breed', $age, '$gender', '$description', '$imagePath', 'available')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Pet information posted successfully!'); window.location.href = '../pet.php';</script>";
        exit;
    } else {
        echo 'Failed to post pet information: ' . $conn->error;
    }

    $conn->close();
} else {
    echo 'Invalid request method.';
}
?>
