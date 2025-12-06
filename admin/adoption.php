<?php
require_once '../conn.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 5;

$offset = ($page - 1) * $perPage;

$searchQuery = '';
if ($search) {
    $searchQuery = " AND (u.username LIKE '%$search%' OR p.name LIKE '%$search%')";
}

$countQuery = "SELECT COUNT(*) as total
               FROM adoption_records ar
               JOIN users u ON ar.user_id = u.id
               JOIN pets p ON ar.pet_id = p.id
               WHERE 1 $searchQuery";
$countResult = $conn->query($countQuery);
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $perPage);

if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$adoptionQuery = "SELECT ar.id, u.username AS user_name, u.id AS user_id, p.name AS pet_name, p.id AS pet_id, ar.adoption_date, ar.status
                  FROM adoption_records ar
                  JOIN users u ON ar.user_id = u.id
                  JOIN pets p ON ar.pet_id = p.id
                  WHERE 1 $searchQuery  
                  ORDER BY ar.created_at DESC LIMIT $offset, $perPage";
$adoptionResult = $conn->query($adoptionQuery);
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Pet Adoption Review</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="" />
    <link rel="stylesheet" href="css/center.css">
    <link rel="stylesheet" href="css/info.css">
    <link rel="stylesheet" href="css/admintopic.css">
</head>

<body>
    <div class="xtx_body">
        <div class="wrapper">
            <?php
            include 'aside.php';
            ?>
            <div class="main">
                <div class="container">
                    <?php if ($adoptionResult->num_rows > 0): ?>
                        <div class="search-filter-container">
                            <div class="search-container">
                                <form method="GET" action="#">
                                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search user or pet name">
                                </form>
                            </div>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th class="hidden">ID</th>
                                    <th>Serial Number</th>
                                    <th>Pet Name</th>
                                    <th>Adopter</th>
                                    <th>Application Time</th>
                                    <th>Application Result</th>
                                    <th>Operation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = ($page - 1) * $perPage + 1; ?>
                                <?php while ($row = $adoptionResult->fetch_assoc()): ?>
                                    <tr>
                                        <td class="hidden"><?php echo $row['id']; ?></td>
                                        <td><?php echo $index++; ?></td>
                                        <td>
                                            <a class="pet-link" href="pet_detail.php?id=<?php echo $row['pet_id']; ?>" target="_blank">
                                                <?php echo htmlspecialchars($row['pet_name']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="#" class="user-link" data-id="<?php echo $row['user_id']; ?>">
                                                <?php echo $row['user_name']; ?>
                                            </a>
                                        </td>
                                        <td><?php echo $row['adoption_date']; ?></td>
                                        <td>
                                            <?php
                                            if ($row['status'] == 'pending') {
                                                echo 'Pending';
                                            } elseif ($row['status'] == 'approved') {
                                                echo 'Agreed';
                                            } elseif ($row['status'] == 'rejected') {
                                                echo 'Rejected';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'pending'): ?>
                                                <a href="action/approve_adoption.php?id=<?php echo $row['id']; ?>&action=approve" class="btn edit-btn">同意</a>
                                                <a href="action/approve_adoption.php?id=<?php echo $row['id']; ?>&action=reject" class="btn delete-btn">拒绝</a>
                                            <?php else: ?>
                                                <span class="btn disabled">Processed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            <img src="../images/empty.png" alt="No Data Available">
                        </div>
                    <?php endif; ?>

                    <div id="editUserModal" class="modal">
                        <div class="modal-content">
                            <span class="close-btn" id="closeEditModalBtn">&times;</span>
                            <form id="editUserForm">
                                <input type="hidden" id="edit_user_id" name="id">
                                <div class="form-container">
                                    <div class="form-column">
                                        <label for="username">Username:</label>
                                        <input type="text" id="username" name="username" required><br>
                                        <label for="real_name">Real Name:</label>
                                        <input type="text" id="real_name" name="real_name" required><br>
                                        <label for="contact_info">Contact Information:</label>
                                        <input type="text" id="contact_info" name="contact_info"><br>
                                        <label for="address">Address:</label>
                                        <input type="text" id="address" name="address"><br>
                                    </div>
                                    <div class="form-column">
                                        <label for="created_at">Registration Date:</label>
                                        <input type="text" id="created_at" name="created_at" required><br>
                                        <label for="updated_at">Last modified:</label>
                                        <input type="text" id="updated_at" name="updated_at" required><br>
                                        <label for="isadmin">Permission</label>
                                        <input type="text" id="isadmin" name="isadmin" required><br>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var modal = document.getElementById("editUserModal");
                            var closeModalBtn = document.getElementById("closeEditModalBtn");
                            var editUserForm = document.getElementById("editUserForm");

                            function openModal(userId) {
                                var xhr = new XMLHttpRequest();
                                xhr.open('GET', 'action/get_user.php?id=' + userId, true);
                                xhr.onload = function() {
                                    if (xhr.status === 200) {
                                        var user = JSON.parse(xhr.responseText);
                                        document.getElementById("edit_user_id").value = user.id;
                                        document.getElementById("username").value = user.username;
                                        document.getElementById("real_name").value = user.real_name;
                                        document.getElementById("contact_info").value = user.contact_info;
                                        document.getElementById("address").value = user.address;
                                        document.getElementById("created_at").value = user.created_at;
                                        document.getElementById("updated_at").value = user.updated_at;
                                        document.getElementById("isadmin").value = user.isadmin == 1 ? 'Administrator' : 'User';

                                        modal.style.display = 'block';
                                    } else {
                                        alert('Unable to retrieve user information');
                                    }
                                };
                                xhr.send();
                            }
                            document.querySelectorAll('.user-link').forEach(function(btn) {
                                btn.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    var userId = this.getAttribute('data-id');
                                    openModal(userId);
                                });
                            });

                            closeModalBtn.onclick = function() {
                                modal.style.display = 'none';
                            };

                            window.onclick = function(event) {
                                if (event.target === modal) {
                                    modal.style.display = 'none';
                                }
                            };
                        });
                    </script>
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
    <script src="../js/bootstrap.js"></script>
</body>

</html>