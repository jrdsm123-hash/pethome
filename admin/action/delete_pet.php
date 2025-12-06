<?php

require_once '../../conn.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $petId = intval($_GET['id']);

    $sql = "SELECT image_path FROM pets WHERE id = $petId";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $pet = $result->fetch_assoc();
        $imagePath = $pet['image_path'];

        if ($imagePath && file_exists('../../' . $imagePath)) {
            unlink('../../' . $imagePath);
        }

        $sql = "DELETE FROM pets WHERE id = $petId";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Pet information deleted successfully!'); window.location.href = '../pet.php';</script>";
            exit;
        } else {
            echo 'Failed to delete pet: ' . $conn->error;
        }
    } else {
        echo 'The pet information does not exist or has been deleted.';
    }

    $conn->close();
} else {
    echo 'Invalid pet ID.';
}
?>
