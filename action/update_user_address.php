<?php
require_once '../conn.php';

session_start();
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

if ($user_id > 0) {

    $province = isset($_POST['provinceInput']) ? htmlspecialchars($_POST['provinceInput']) : '';
    $city = isset($_POST['cityInput']) ? htmlspecialchars($_POST['cityInput']) : '';
    $county = isset($_POST['countyInput']) ? htmlspecialchars($_POST['countyInput']) : '';
    $detail_address = isset($_POST['detailAddress']) ? htmlspecialchars($_POST['detailAddress']) : '';

 
    $full_address = $province . ' ' . $city . ' ' . $county . ' ' . $detail_address;

    $sql = "UPDATE users SET address = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $full_address, $user_id);

    if ($stmt->execute()) {
        echo "<script>alert('Address update failed:'); window.location.href = '../address.php';</script>";
    } else {
      
        echo "Address update failed: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "<script>alert('Please log in to continue.'); window.location.href = '../login.html';</script>";
}

$conn->close();
?>
