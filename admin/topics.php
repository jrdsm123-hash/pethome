<?php
require_once '../conn.php';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 5;

$offset = ($page - 1) * $perPage;

$topicQueryBase = "FROM topics WHERE title LIKE '%$search%'";

$countQuery = "SELECT COUNT(*) as total " . $topicQueryBase;
$countResult = $conn->query($countQuery);
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $perPage);

if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$topicQuery = "SELECT * " . $topicQueryBase . " ORDER BY created_at DESC LIMIT $offset, $perPage";
$topicResult = $conn->query($topicQuery);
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
                    <div class="search-filter-container">
                        <div class="search-container">
                            <form method="GET" action="topics.php">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search topic title Enter key search">
                            </form>
                        </div>

                        <div class="add-btn-container">
                            <button class="add-btn" id="openModalBtn">Publish a special topic</button>
                        </div>

                        <div id="topicModal" class="modal">
                            <div class="modal-content">
                                <span class="close-btn" id="closeModalBtn">&times;</span>
                                <form id="addtopicForm" action="action/add_topic.php" method="POST" enctype="multipart/form-data">
                                    <div class="form-container">
                                        <div class="form-column">
                                            <label for="name">title:</label>
                                            <input type="text" id="name" name="name" required><br>
                                            <label for="description">describe:</label>
                                            <textarea id="edit_description" name="description" required></textarea><br>
                                            <label for="content">Details:</label>
                                            <textarea id="edit_content" name="content" required></textarea><br>
                                        </div>

                                        <div class="form-column">
                                            <label for="image">Upload image:</label>
                                            <input type="file" id="image" name="image" accept="image/*" required><br>
                                            <div id="imagePreviewContainer">
                                                <img id="imagePreview" src="" alt="Image Preview" style="display:none; max-width: 60%; height: auto;">
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <button type="submit" class="add-btn">submit</button>
                                </form>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var modal = document.getElementById("topicModal");
                                var openModalBtn = document.getElementById("openModalBtn");
                                var closeModalBtn = document.getElementById("closeModalBtn");

                                openModalBtn.onclick = function() {
                                    modal.style.display = "flex";
                                }

                                closeModalBtn.onclick = function() {
                                    modal.style.display = "none";
                                }
                                window.onclick = function(event) {
                                    if (event.target === modal) {
                                        modal.style.display = 'none';
                                    }
                                };
                                var imageInput = document.getElementById("image");
                                var imagePreview = document.getElementById("imagePreview");

                                imageInput.addEventListener("change", function() {
                                    var file = imageInput.files[0];
                                    if (file) {
                                        var reader = new FileReader();
                                        reader.onload = function(e) {
                                            imagePreview.src = e.target.result;
                                            imagePreview.style.display = "block";
                                        }
                                        reader.readAsDataURL(file);
                                    } else {
                                        imagePreview.src = "";
                                        imagePreview.style.display = "none";
                                    }
                                });
                            });
                        </script>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th class="hidden">ID</th>
                                <th>Serial Number</th>
                                <th>picture</th>
                                <th>title</th>
                                <th>describe</th>
                                <th>Pageviews</th>
                                <th>Release time</th>
                                <th>operate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($topicResult->num_rows > 0): ?>
                                <?php $index = ($page - 1) * $perPage + 1; ?>
                                <?php while ($topic = $topicResult->fetch_assoc()): ?>
                                    <tr>
                                        <td class="hidden"><?php echo $topic['id']; ?></td>
                                        <td><?php echo $index++; ?></td>
                                        <td><img src="../<?php echo $topic['image_path']; ?>" alt="Special Feature Images"></td>
                                        <td><?php echo htmlspecialchars($topic['title']); ?></td>
                                        <td><?php echo htmlspecialchars($topic['description']); ?></td>
                                        <td><?php echo $topic['views']; ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($topic['created_at'])); ?></td>
                                        <td>
                                            <a href="#" class="btn edit-btn" data-id="<?php echo $topic['id']; ?>">edit</a>
                                            <a href="action/delete_topic.php?id=<?php echo $topic['id']; ?>" class="btn delete-btn" onclick="return confirm('Do you want to confirm the deletion of this topic?');">delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">No special topic yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <div id="editTopicModal" class="modal">
                        <div class="modal-content">
                            <span class="close-btn" id="closeEditModalBtn">&times;</span>
                            <form id="editTopicForm" action="action/update_topic.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" id="edit_topic_id" name="id">
                                <div class="form-container">
                                    <div class="form-column">
                                        <label for="title">title:</label>
                                        <input type="text" id="title" name="title" required><br>

                                        <label for="description">describe:</label>
                                        <textarea id="description" name="description" required></textarea><br>

                                        <label for="content">Details:</label>
                                        <textarea id="content" name="content" required></textarea><br>
                                    </div>
                                    <div class="form-column">
                                        <label for="edit_image">Upload new image:</label>
                                        <input type="file" id="edit_image" name="image" accept="image/*" onchange="previewImage(this)"><br>
                                        <div id="imagePreviewContainer">
                                            <img id="edit_image_preview" src="" alt="Image Preview" style="max-width: 65%; height: auto;">
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <button type="submit" class="add-btn">Submit changes</button>
                            </form>
                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var modal = document.getElementById("editTopicModal");
                            var closeModalBtn = document.getElementById("closeEditModalBtn");

                            function openModal(topicId) {
                                // 使用 AJAX 获取专题数据
                                var xhr = new XMLHttpRequest();
                                xhr.open('GET', 'action/get_topic.php?id=' + topicId, true);
                                xhr.onload = function() {
                                    if (xhr.status === 200) {
                                        var topic = JSON.parse(xhr.responseText);

                                        if (topic.error) {
                                            alert(topic.error);
                                        } else {
                                            document.getElementById("edit_topic_id").value = topic.id;
                                            document.getElementById("title").value = topic.title;
                                            document.getElementById("description").value = topic.description;
                                            document.getElementById("content").value = topic.content;

                                            var imagePreview = document.getElementById("edit_image_preview");
                                            imagePreview.src = '../' + topic.image_path;
                                            imagePreview.style.display = "block";

                                            modal.style.display = 'block';
                                        }
                                    } else {
                                        alert('Request failed, please try again later.');
                                    }
                                };
                                xhr.send();
                            }

                            document.querySelectorAll('.edit-btn').forEach(function(btn) {
                                btn.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    var topicId = this.getAttribute('data-id');
                                    openModal(topicId);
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

                            var imageInput = document.getElementById("edit_image");
                            var imagePreview = document.getElementById("edit_image_preview");

                            imageInput.addEventListener("change", function() {
                                var file = imageInput.files[0];
                                if (file) {
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                        imagePreview.src = e.target.result;
                                        imagePreview.style.display = "block";
                                    }
                                    reader.readAsDataURL(file);
                                } else {
                                    imagePreview.src = "";
                                    imagePreview.style.display = "none";
                                }
                            });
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