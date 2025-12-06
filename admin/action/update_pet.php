<?php
require_once '../../conn.php';

$id = intval($_POST['id']);
$name = $_POST['name'];
$age = $_POST['age'];
$species = $_POST['species'];
$gender = $_POST['gender'] === '公' ? 'male' : 'female'; 
$breed = $_POST['breed'];
$description = $_POST['description'];

$sql = "SELECT image_path FROM pets WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$pet = $result->fetch_assoc();
$currentImagePath = $pet['image_path'];
$stmt->close();

$imagePath = $currentImagePath; 
if (!empty($_FILES['image']['name'])) {
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $targetDir = '../../uploads/pet/';
    $targetFile = $targetDir . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $imagePath = 'uploads/pet/' . $imageName;
    } else {
        echo "<script>alert('Image upload failed.'); window.location.href = '../pet.php';</script>";
        exit;
    }
}

$updateQuery = "UPDATE pets SET 
                name = ?, 
                age = ?, 
                species = ?, 
                gender = ?, 
                breed = ?, 
                description = ?, 
                image_path = ? 
                WHERE id = ?";

$stmt = $conn->prepare($updateQuery);
$stmt->bind_param('sssssssi', $name, $age, $species, $gender, $breed, $description, $imagePath, $id);

if ($stmt->execute()) {
    echo "<script>alert('Pet information updated successfully!'); window.location.href = '../pet.php';</script>";
    exit;
} else {
    echo 'Update failed: ' . $stmt->error;
}

$stmt->close();
$conn->close();
?>
