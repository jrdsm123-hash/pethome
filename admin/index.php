<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Pet Home - Backend Homepage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="" />
    <link rel="stylesheet" href="css/center.css">
    <link rel="stylesheet" href="css/info.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <div class="xtx_body">
        <div class="wrapper">
            <?php include 'aside.php'; ?>

            <?php
            $adoption_count_sql = "SELECT COUNT(*) AS count FROM adoption_records";
            $appointments_count_sql = "SELECT COUNT(*) AS count FROM appointments";
            $message_count_sql = "SELECT COUNT(*) AS count FROM message";
            $pets_count_sql = "SELECT COUNT(*) AS count FROM pets";
            $topics_count_sql = "SELECT COUNT(*) AS count FROM topics";
            $users_count_sql = "SELECT COUNT(*) AS count FROM users";

            $adoption_count_result = $conn->query($adoption_count_sql);
            $appointments_count_result = $conn->query($appointments_count_sql);
            $message_count_result = $conn->query($message_count_sql);
            $pets_count_result = $conn->query($pets_count_sql);
            $topics_count_result = $conn->query($topics_count_sql);
            $users_count_result = $conn->query($users_count_sql);

            $adoption_count = $adoption_count_result->fetch_assoc()['count'];
            $appointments_count = $appointments_count_result->fetch_assoc()['count'];
            $message_count = $message_count_result->fetch_assoc()['count'];
            $pets_count = $pets_count_result->fetch_assoc()['count'];
            $topics_count = $topics_count_result->fetch_assoc()['count'];
            $users_count = $users_count_result->fetch_assoc()['count'];

            $conn->close();
            ?>

            <div class="main">
                <div class="row">
                    <div class="col">
                        <div class="card">
                            <img src="../uploads/admin/sq.svg" alt="Adoption">
                            <div class="card-header">Adoption application</div>
                            <p>total: <?php echo $adoption_count; ?> </p>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card">
                            <img src="../uploads/admin/yy.svg" alt="Appointments">
                            <div class="card-header">Number of reservations</div>
                            <p>total: <?php echo $appointments_count; ?> </p>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card">
                            <img src="../uploads/admin/ly.svg" alt="Messages">
                            <div class="card-header">message</div>
                            <p>total: <?php echo $message_count; ?> </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="card">
                            <img src="../uploads/admin/cw.svg" alt="Pets">
                            <div class="card-header">Number of pets</div>
                            <p>total: <?php echo $pets_count; ?> </p>
                        </div>
                    </div>


                    <div class="col">
                        <div class="card">
                            <img src="../uploads/admin/zt.svg" alt="Topics">
                            <div class="card-header">Number of pets</div>
                            <p>total: <?php echo $topics_count; ?> </p>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card">
                            <img src="../uploads/admin/yh.svg" alt="Users">
                            <div class="card-header">Number of users</div>
                            <p>total: <?php echo $users_count; ?> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/jquery-2.2.3.min.js"></script>
    <script src="../js/bootstrap.js"></script>
</body>

</html>