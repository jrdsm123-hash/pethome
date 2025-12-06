<?php
require_once '../../conn.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $petId = intval($_GET['id']);

    $sql = "SELECT * FROM pets WHERE id = $petId";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $pet = $result->fetch_assoc();
        echo json_encode($pet);
    } else {
        echo json_encode(['error' => 'The pet does not exist']);
    }

    $conn->close();
} else {
    echo json_encode(['error' => 'Invalid pet ID']);
}
?>
