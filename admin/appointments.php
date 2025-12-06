<?php
require_once '../conn.php';
session_start();

$currentUserId = $_SESSION['user_id'];

$isAdminQuery = "SELECT isadmin FROM users WHERE id = ?";
$stmt = $conn->prepare($isAdminQuery);
$stmt->bind_param('i', $currentUserId);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();
$isAdmin = $userData['isadmin'];
$stmt->close();

$appointmentQuery = "SELECT a.id AS appointment_id, a.name AS appointment_name, a.phone AS appointment_phone, a.service AS appointment_service, a.created_at AS appointment_time, 
                        u.username AS user_username, u.avatar AS user_avatar
                     FROM appointments a
                     LEFT JOIN users u ON a.user_id = u.id
                     ORDER BY a.created_at DESC";

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 7;
$offset = ($page - 1) * $itemsPerPage;

$totalAppointmentsQuery = "SELECT COUNT(*) AS total FROM appointments";
$totalAppointmentsResult = $conn->query($totalAppointmentsQuery);
$totalAppointments = $totalAppointmentsResult->fetch_assoc()['total'];

$totalPages = ceil($totalAppointments / $itemsPerPage);

$appointmentQuery .= " LIMIT $offset, $itemsPerPage";
$appointmentResult = $conn->query($appointmentQuery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $appointmentId = (int)$_POST['appointment_id'];
        $deleteQuery = "DELETE FROM appointments WHERE id = ?";
        $stmt = $conn->prepare($deleteQuery);
        $stmt->bind_param('i', $appointmentId);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['delete_multiple']) && !empty($_POST['appointment_ids'])) {
        $appointmentIds = implode(",", array_map('intval', $_POST['appointment_ids']));
        $deleteMultipleQuery = "DELETE FROM appointments WHERE id IN ($appointmentIds)";
        $conn->query($deleteMultipleQuery);
    }

    if (isset($_POST['delete_all'])) {
        $deleteAllQuery = "DELETE FROM appointments";
        $conn->query($deleteAllQuery);
    }
    header("Location: booking.php");
}
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Appointment Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="" />
    <link rel="stylesheet" href="css/center.css">
    <link rel="stylesheet" href="css/info.css">
    <link rel="stylesheet" href="css/appointments.css">
</head>

<body>
    <div class="xtx_body">
        <div class="wrapper">
            <?php include 'aside.php'; ?>
            <div class="main">
                <div class="container">
                    <?php if ($appointmentResult->num_rows > 0): ?>
                        <form action="#" method="POST" id="appointments-form">
                            <table class="appointments-table">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all"></th>
                                        <th>Profile Picture</th>
                                        <th>Username</th>
                                        <th>Contact Information</th>
                                        <th>Appointment Service</th>
                                        <th>Appointment time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($appointment = $appointmentResult->fetch_assoc()): ?>
                                        <tr>
                                            <td><input type="checkbox" name="appointment_ids[]" value="<?php echo $appointment['appointment_id']; ?>" class="appointment-checkbox"></td>
                                            <td><img src="../<?php echo $appointment['user_avatar'] ?: '../uploads/avatar/default.jpg'; ?>" alt="Avatar" class="avatar"></td>
                                            <td><?php echo $appointment['user_username']; ?></td>
                                            <td><?php echo $appointment['appointment_phone']; ?></td>
                                            <td><?php echo $appointment['appointment_service']; ?></td>
                                            <td><?php echo $appointment['appointment_time']; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>

                            <div class="actions">
                                <button type="submit" name="delete_multiple" class="btn-delete" id="batch-delete" disabled>Batch Delete</button>
                                <button type="submit" name="delete_all" class="btn-delete" id="clear-all">Clear All</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="no-data">
                            <img src="../images/empty.png" alt="No Data Available">
                        </div>
                    <?php endif; ?>

                    <div class="pagination">
                        <?php if ($totalPages > 1): ?>
                            <?php
                            $queryString = $_GET;
                            unset($queryString['page']);
                            $baseUrl = '?' . http_build_query($queryString);
                            ?>

                            <?php if ($page > 1): ?>
                                <a href="<?php echo $baseUrl . '&page=' . ($page - 1); ?>">Previous page</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="current"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="<?php echo $baseUrl . '&page=' . $i; ?>"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="<?php echo $baseUrl . '&page=' . ($page + 1); ?>">Next page</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script src="../js/jquery-2.2.3.min.js"></script>
    <script>
        document.getElementById('select-all').addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('.appointment-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = document.getElementById('select-all').checked;
            });
            toggleBatchDeleteButton();
        });

        function toggleBatchDeleteButton() {
            const selectedCheckboxes = document.querySelectorAll('.appointment-checkbox:checked');
            const batchDeleteButton = document.getElementById('batch-delete');
            batchDeleteButton.disabled = selectedCheckboxes.length === 0;
        }

        document.querySelectorAll('.appointment-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', toggleBatchDeleteButton);
        });

        document.getElementById('batch-delete').addEventListener('click', function(event) {
            if (!confirm('Are you sure you want to delete the selected appointment information?')) {
                event.preventDefault();
            }
        });

        document.getElementById('clear-all').addEventListener('click', function(event) {
            if (!confirm('Are you sure you want to clear all appointment information?')) {
                event.preventDefault();
            }
        });
    </script>
</body>

</html>