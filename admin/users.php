<?php
require_once '../conn.php';
session_start();

$currentUserId = $_SESSION['user_id'];

$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 5;
$offset = ($page - 1) * $perPage;
$userQueryBase = "FROM users WHERE username LIKE '%$search%'";

$countQuery = "SELECT COUNT(*) as total " . $userQueryBase;
$countResult = $conn->query($countQuery);
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $perPage);
if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$userQuery = "SELECT * " . $userQueryBase . " LIMIT $offset, $perPage";
$userResult1 = $conn->query($userQuery);
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Pet Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="" />
    <link rel="stylesheet" href="css/center.css">
    <link rel="stylesheet" href="css/info.css">
    <link rel="stylesheet" href="css/product.css">
</head>

<body>
    <div class="xtx_body">
        <div class="wrapper">
            <?php
            include 'aside.php';
            ?>
            <div class="main">
                <div class="container">
                    <div class="search-filter-container">
                        <div class="search-container">
                            <form method="GET" action="users.php">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search username Enter key search">
                            </form>
                        </div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th class="hidden">ID</th>
                                <th>Serial Number</th>
                                <th>avatar</th>
                                <th>username</th>
                                <th>Real name</th>
                                <th>Contact information</th>
                                <th>Permissions</th>
                                <th style="width:25%">operate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($userResult1->num_rows > 0): ?>
                                <?php $index = ($page - 1) * $perPage + 1; ?>
                                <?php while ($user = $userResult1->fetch_assoc()): ?>
                                    <tr>
                                        <td class="hidden"><?php echo $user['id']; ?></td>
                                        <td><?php echo $index++; ?></td>
                                        <td>
                                            <img src="../<?php echo $user['avatar'] ? $user['avatar'] : 'uploads/avatar/default.jpg'; ?>" alt="User Avatar" class="avatar-img">
                                        </td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['real_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['contact_info']); ?></td>
                                        <td>
                                            <?php if ($user['isadmin'] == '1'): ?>
                                                <span class="admin">administrator</span>
                                            <?php else: ?>
                                                <span class="user">user</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="#" class="btn edit-btn" data-id="<?php echo $user['id']; ?>">Details</a>

                                            <?php if ($user['id'] != $currentUserId): ?>
                                                <?php if ($user['isadmin']): ?>
                                                    <?php if ($user['isadmin'] == '1'): ?>
                                                        <a href="action/change_role.php?id=<?php echo $user['id']; ?>&action=remove" class="btn remove-admin-btn">Remove from management</a>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <?php if ($user['isadmin'] == '0'): ?>
                                                        <a href="action/change_role.php?id=<?php echo $user['id']; ?>&action=add" class="btn add-admin-btn">Appointment Management</a>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if ($user['isadmin'] != '1'): ?>
                                                <a href="action/delete_user.php?id=<?php echo $user['id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this user? Deleting this user will erase all records for that user.');">delete</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">No users yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div id="editUserModal" class="modal">
                        <div class="modal-content">
                            <span class="close-btn" id="closeEditModalBtn">&times;</span>
                            <form id="editUserForm">
                                <input type="hidden" id="edit_user_id" name="id">
                                <div class="form-container">
                                    <div class="form-column">
                                        <label for="username">username:</label>
                                        <input type="text" id="username" name="username" required><br>
                                        <label for="real_name">Real Name:</label>
                                        <input type="text" id="real_name" name="real_name" required><br>
                                        <label for="contact_info">Contact information:</label>
                                        <input type="text" id="contact_info" name="contact_info"><br>
                                        <label for="address">address:</label>
                                        <input type="text" id="address" name="address"><br>
                                    </div>
                                    <div class="form-column">
                                        <label for="created_at">Registration time:</label>
                                        <input type="text" id="created_at" name="created_at" required><br>
                                        <label for="updated_at">Last modified time:</label>
                                        <input type="text" id="updated_at" name="updated_at" required><br>
                                        <label for="isadmin">Permissions</label>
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
                                // 使用 AJAX 获取用户数据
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
                                        document.getElementById("isadmin").value = user.isadmin == 1 ? 'administrator' : 'user';

                                        modal.style.display = 'block';
                                    } else {
                                        alert('Unable to obtain user information');
                                    }
                                };
                                xhr.send();
                            }
                            document.querySelectorAll('.edit-btn').forEach(function(btn) {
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
                                <a href="<?php echo $baseUrl . '&page=' . ($page - 1); ?>">Previous Page</a>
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