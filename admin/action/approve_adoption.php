<?php
require_once '../../conn.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

$message = '';

if ($id > 0 && in_array($action, ['approve', 'reject'])) {
    if ($action == 'approve') {
        $sql = "UPDATE adoption_records SET status = 'approved' WHERE id = $id AND status = 'pending'";

        if ($conn->query($sql) === TRUE) {
            $message = 'Your application has been approved!';
        } else {
            $message = 'Failed to approve the application, please try again!';
        }
    } elseif ($action == 'reject') {
        $sql = "UPDATE adoption_records SET status = 'rejected' WHERE id = $id AND status = 'pending'";

        if ($conn->query($sql) === TRUE) {
            $petIdQuery = "SELECT pet_id FROM adoption_records WHERE id = $id";
            $petIdResult = $conn->query($petIdQuery);
            if ($petIdResult->num_rows > 0) {
                $pet = $petIdResult->fetch_assoc();
                $petId = $pet['pet_id'];

                $updatePetSql = "UPDATE pets SET status = 'available' WHERE id = $petId";
                if ($conn->query($updatePetSql) === TRUE) {
                    $message = 'The application has been rejected, and the pet status has been restored to available for adoption!';
                } else {
                    $message = 'Failed to reject the request, pet status update failed!';
                }
            } else {
                $message = 'No pet information found for this application!';
            }
        } else {
            $message = 'Failed to reject the application, please try again!';
        }
    }
} else {
    $message = 'Invalid operation';
}

$conn->close();

echo "<script>alert('$message'); window.location.href = '../adoption.php';</script>";
?>
