<?php
session_start();
require_once '../conn.php';

$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
$pet_id = isset($_POST['pet_id']) ? intval($_POST['pet_id']) : 0;

if ($user_id > 0 && $pet_id > 0) {
   
    $pet_check_sql = "SELECT status FROM pets WHERE id = $pet_id";
    $pet_result = $conn->query($pet_check_sql);

    if ($pet_result->num_rows > 0) {
        $pet = $pet_result->fetch_assoc();

        if ($pet['status'] === 'available') {
          
            $insert_sql = "INSERT INTO adoption_records (user_id, pet_id, adoption_date, status) VALUES ($user_id, $pet_id, NOW(), 'pending')";
            if ($conn->query($insert_sql) === TRUE) {
               
                $update_sql = "UPDATE pets SET status = 'adopted' WHERE id = $pet_id";
                if ($conn->query($update_sql) === TRUE) {
                    echo 'Adoption application has been submitted';
                } else {
                    echo 'Failed to update pet status';
                }
            } else {
                echo 'Adoption application submission failed, please try again later';
            }
        } else {
            echo 'This pet has been adopted';
        }
    } else {
        echo 'The pet does not exist';
    }
} else {
    echo 'Invalid user or petID';
}

$conn->close();
?>
