<?php

require_once '../conn.php';
session_start();


$search = isset($_GET['search']) ? $_GET['search'] : '';

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 5;

$offset = ($page - 1) * $perPage;

$petQueryBase = "FROM pets WHERE name LIKE '%$search%'";

$countQuery = "SELECT COUNT(*) as total " . $petQueryBase;
$countResult = $conn->query($countQuery);
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $perPage);

if ($page > $totalPages && $totalPages > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$petQuery = "SELECT * " . $petQueryBase . " LIMIT $offset, $perPage";
$petResult = $conn->query($petQuery);
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Pet Home - Pet Information Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="css/center.css">
    <link rel="stylesheet" href="css/info.css">
    <link rel="stylesheet" href="css/product.css">
</head>

<body>
    <div class="xtx_body">
        <div class="wrapper">
            <?php include 'aside.php'; ?>
            <div class="main">
                <div class="container">
                    <div class="search-filter-container">
                        <div class="search-container">
                            <form method="GET" action="pet.php">
                                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="搜索宠物名称 回车键搜索">
                            </form>
                        </div>
                        <div class="add-btn-container">
                            <button class="add-btn" id="openModalBtn">Release Information</button>
                        </div>
                    </div>

                    <div id="petModal" class="modal">
                        <div class="modal-content">
                            <span class="close-btn" id="closeModalBtn">&times;</span>
                            <form id="addpetForm" action="action/add_pet.php" method="POST" enctype="multipart/form-data">
                                <div class="form-container">
                                    <div class="form-column">
                                        <label for="name">name:</label>
                                        <input type="text" id="name" name="name" required><br>
                                        <label for="age">age:</label>
                                        <input type="text" id="age" name="age" required><br>
                                        <label for="species">type:</label>
                                        <input type="text" id="species" name="species" required><br>
                                        <label for="gender">gender:</label>
                                        <select id="gender" name="gender" required style="width:250px;">
                                            <option value="">Please select gender</option>
                                            <option value="male">male</option>
                                            <option value="female">female</option>
                                        </select><br>
                                        <label for="breed">variety:</label>
                                        <input type="text" id="breed" name="breed" required><br>
                                    </div>
                                    <div class="form-column">
                                        <label for="description">describe:</label>
                                        <textarea id="edit_description" name="description" required></textarea><br>
                                        <label for="image">Upload image:</label>
                                        <input type="file" id="image" name="image" accept="image/*" required><br>
                                        <div id="imagePreviewContainer">
                                            <img id="imagePreview" src="" alt="Image Preview" style="display:none; max-width: 40%; height: auto;">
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
                            var modal = document.getElementById("petModal");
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
                    <table>
                        <thead>
                            <tr>
                                <th>Serial Number</th>
                                <th>picture</th>
                                <th>name</th>
                                <th>type</th>
                                <th>variety</th>
                                <th>age</th>
                                <th>gender</th>
                                <th>state</th>
                                <th style="width:25%">operate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($petResult->num_rows > 0): ?>
                                <?php $index = ($page - 1) * $perPage + 1; ?>
                                <?php while ($pet = $petResult->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $index++; ?></td>
                                        <td>
                                            <img src="../<?php echo $pet['image_path'] ? $pet['image_path'] : 'uploads/pets/default.jpg'; ?>" alt="Pet pictures" class="pet-img">
                                        </td>
                                        <td><?php echo htmlspecialchars($pet['name']); ?></td>
                                        <td><?php echo htmlspecialchars($pet['species']); ?></td>
                                        <td><?php echo htmlspecialchars($pet['breed']); ?></td>
                                        <td><?php echo $pet['age']; ?>age</td>
                                        <td>
                                            <?php echo $pet['gender'] === 'male' ? 'male' : 'female'; ?>
                                        </td>
                                        <td>
                                            <?php echo $pet['status'] === 'available' ? 'Adoption available' : 'Adopted'; ?>
                                        </td>
                                        <td>
                                            <a href="#" class="btn edit-btn" data-id="<?php echo $pet['id']; ?>">edit</a>
                                            <a href="action/delete_pet.php?id=<?php echo $pet['id']; ?>" class="btn delete-btn" onclick="return confirm('Do you want to confirm deleting this pets information?')">delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9">No pet information available.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div id="editPetModal" class="modal">
                        <div class="modal-content">
                            <span class="close-btn" id="closeEditModalBtn">&times;</span>
                            <form id="editPetForm" action="action/update_pet.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" id="edit_pet_id" name="id">
                                <div class="form-container">
                                    <div class="form-column">
                                        <label for="edit_name">Pet Name:</label>
                                        <input type="text" id="edit_name" name="name" required><br>

                                        <label for="edit_age">age:</label>
                                        <input type="text" id="edit_age" name="age" required><br>

                                        <label for="edit_species">type:</label>
                                        <input type="text" id="edit_species" name="species" required><br>

                                        <label for="edit_gender">gender:</label>
                                        <select id="edit_gender" name="gender" style="width: 260px;">
                                            <option value="male">male</option>
                                            <option value="female">female</option>
                                        </select><br>

                                        <label for="edit_breed">variety:</label>
                                        <input type="text" id="edit_breed" name="breed"><br>
                                    </div>
                                    <div class="form-column">
                                        <label for="edit_description">describe:</label>
                                        <textarea id="description" name="description" required></textarea><br>

                                        <label for="edit_image">Upload new image:</label>
                                        <input type="file" id="edit_image" name="image" accept="image/*" onchange="previewImage(this)"><br>

                                        <div id="imagePreviewContainer">
                                            <img id="edit_image_preview" src="" alt="Image Preview" style="max-width: 25%; height: auto;">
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
                            var modal = document.getElementById("editPetModal");
                            var closeModalBtn = document.getElementById("closeEditModalBtn");

                            function openModal(petId) {
                                // 使用 AJAX 获取宠物数据
                                var xhr = new XMLHttpRequest();
                                xhr.open('GET', 'action/get_pet.php?id=' + petId, true);
                                xhr.onload = function() {
                                    if (xhr.status === 200) {
                                        var pet = JSON.parse(xhr.responseText);
                                        if (!pet.error) {
                                            document.getElementById('edit_name').value = pet.name;
                                            document.getElementById('edit_age').value = pet.age;
                                            document.getElementById('edit_species').value = pet.species;

                                            var genderSelect = document.getElementById('edit_gender');
                                            if (pet.gender === 'male') {
                                                genderSelect.value = 'male';
                                            } else if (pet.gender === 'female') {
                                                genderSelect.value = 'female';
                                            }

                                            document.getElementById('description').value = pet.description;

                                            document.getElementById('edit_breed').value = pet.breed;
                                            document.getElementById('edit_image_preview').src = '../' + pet.image_path;
                                            document.getElementById('edit_pet_id').value = pet.id;

                                            var modal = document.getElementById("editPetModal");
                                            modal.style.display = 'flex';
                                        } else {
                                            alert(pet.error);
                                        }
                                    }
                                };
                                xhr.send();
                            }
                            document.querySelectorAll('.edit-btn').forEach(function(btn) {
                                btn.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    var petId = this.getAttribute('data-id');
                                    openModal(petId);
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