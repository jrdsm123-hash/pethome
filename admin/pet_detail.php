<?php
session_start();
require_once '../conn.php';

$pet_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

$pet_sql = "SELECT id, name, species, breed, age, gender, description, image_path, status, created_at FROM pets WHERE id = $pet_id";
$pet_result = $conn->query($pet_sql);
$pet = $pet_result->fetch_assoc();

$gender = $pet['gender'] === 'male' ? 'male' : 'female';

$adopt_status = $pet['status'] === 'available' ? '<span style="color: green;">Not yet adopted</span>' : '<span style="color: red;">Adopted</span>';
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Pet Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="" />
    <link rel="stylesheet" href="../css/shop.css">
    <link rel="stylesheet" href="../css/goodsdetail.css">
    <link rel="stylesheet" href="../css/iconfont/iconfont.css">
</head>

<body>
    <div class="main">
        <div class="container" style="margin-top:80px;">
            <div class="product-details">
                <div class="product-images">
                    <div class="preview_img">
                        <img src="../<?php echo htmlspecialchars($pet['image_path']); ?>" alt="Pet pictures" class="main-image" data-magnified-url="<?php echo htmlspecialchars($pet['image_path']); ?>">
                    </div>
                </div>

                <div class="product-info">
                    <br>
                    <br>
                    <h1><?php echo htmlspecialchars($pet['name']); ?></h1>
                    <p class="description"><?php echo htmlspecialchars($pet['description']); ?></p>
                    <p class="petinfo">variety:<span style="color:#777;"><?php echo htmlspecialchars($pet['breed']); ?></span></p>
                    <p class="petinfo">age:<span style="color:#777;"><?php echo htmlspecialchars($pet['age']); ?>old</span></p>
                    <p class="petinfo">gender:<span style="color:#777;"><?php echo $gender; ?></span></p>
                    <p class="petinfo">Release time:<small style="color:#777;"><?php echo htmlspecialchars($pet['created_at']); ?></small></p>
                    <p class="petinfo">Adoption status:<?php echo $adopt_status; ?></p> 
                    <input type="hidden" id="pet-id" value="<?php echo htmlspecialchars($pet_id); ?>" />
                </div>
            </div>
        </div>
    </div>
    <br>
</body>

</html>