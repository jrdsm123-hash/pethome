<?php
require_once '../conn.php';

session_start();

$userId = $_SESSION['user_id'];


$sql = "SELECT real_name, avatar, isadmin FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$userResult = $stmt->get_result();


$real_name = 'Not logged in';
$avatar = 'uploads/avatar/default.jpg';


if ($userResult && $userResult->num_rows > 0) {
    $user = $userResult->fetch_assoc();
    $real_name = htmlspecialchars($user['real_name']); // 防止 XSS 攻击
    $avatar = htmlspecialchars($user['avatar']); // 防止 XSS 攻击
    $isAdmin = $user['isadmin'];

    if (empty($avatar)) {
        $avatar = 'uploads/avatar/default.jpg';
    }
} else {
    $real_name = 'Not logged in';
    $avatar = 'uploads/avatar/default.jpg';
}
?>

<div class="aside">
    <div class="touxiang">
        <img src="../<?php echo $avatar; ?>" alt="User Avatar">
    </div>
    <div class="name">
        <a href="index.php"><span>Welcome to the backend</span></a><br>
        <br>
        <span><?php echo $real_name; ?></span>
    </div>
    <br>
    <hr>
    <div class="daohang">
        <ul>
            <li><a href="pet.php">Pet Management</a></li>
            <li><a href="users.php">User Management</a></li>
            <li><a href="messages.php">Message Management</a></li>
            <li><a href="appointments.php">Appointment Management</a></li>
            <li><a href="topics.php">Topic Management</a></li>
            <li><a href="comments.php">Feature Commentary</a></li>
            <li><a href="adoption.php">Adoption Review</a></li>
            <li><a href="../index.php">Return to the foreground</a></li>
        </ul>
    </div>
</div>