<?php

require_once '../conn.php';
session_start();


$userId = $_SESSION['user_id'];
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
$captchaInput = isset($_POST['captcha']) ? trim($_POST['captcha']) : '';


if ($captchaInput !== $_SESSION['captcha_code']) {
    echo "<script>alert('Incorrect verification code'); window.location.href = '../recharge.php';</script>";
    exit;
}


if ($amount <= 0) {
    echo "<script>alert('The top-up amount must be greater than0'); window.location.href = '../recharge.php';</script>";
    exit;
}


$conn->begin_transaction();

try {
   
    $updateBalanceSql = "UPDATE users SET balance = balance + ? WHERE id = ?";
    $stmt = $conn->prepare($updateBalanceSql);
    $stmt->bind_param("di", $amount, $userId); // "d" for amount, "i" for userId
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        throw new Exception("Failed to update user balance");
    }


    $insertTransactionSql = "INSERT INTO transaction_records (user_id, amount, transaction_type, transaction_time) VALUES (?, ?, 'credit', NOW())";
    $stmt = $conn->prepare($insertTransactionSql);
    $stmt->bind_param("id", $userId, $amount); // "i" for userId, "d" for amount
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        throw new Exception("Failed to insert top-up record");
    }


    $conn->commit();

    
    unset($_SESSION['captcha_code']);

    echo "<script>alert('Top-up successful'); window.location.href = '../recharge.php';</script>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>alert('Top-up failed, please try again:" . $e->getMessage() . "'); window.location.href = '../recharge.php';</script>";
}

$conn->close();
?>
