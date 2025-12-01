<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

require_once '../../db.php';

// Lấy ID sản phẩm
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: list.php');
    exit;
}

$error = '';
$success = '';

// Lấy thông tin sản phẩm hiện tại
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    header('Location: list.php');
    exit;
}

$product = $result->fetch_assoc();

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $brand = isset($_POST['brand']) ? trim($_POST['brand']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $specifications = isset($_POST['specifications']) ? trim($_POST['specifications']) : '';
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
    $image_url = isset($_POST['image_url']) ? trim($_POST['image_url']) : '';
    
    // Cập nhật sản phẩm
    $sql = "UPDATE products SET 
            name = '$name',
            brand = '$brand',
            price = $price,
            description = '$description',
            specifications = '$specifications',
            stock = $stock,
            image_url = '$image_url'
            WHERE id = $product_id";
    
    if ($conn->query($sql)) {
        $success = 'Cập nhật sản phẩm thành công!';
        // Lấy lại thông tin đã cập nhật
        $result = $conn->query("SELECT * FROM products WHERE id = $product_id");
        $product = $result->fetch_assoc();
    } else {
        $error = 'Lỗi: ' . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm - Admin</title>
    <link rel="stylesheet" href="/Web_dien_thoai/assets/css/style.css">
</head>

<body>
    <div class="admin-header">
        <h1>Sửa sản phẩm</h1>
        <div class="admin-info">
            <span>Xin chào, <strong><?php echo $_SESSION['admin_username']; ?></strong></span>
            <a href="../logout.php">Đăng xuất</a>
        </div>
    </div>

    <div class="admin-container">
        <div class="admin-actions">
            <a href="list.php">← Quay lại danh sách</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="admin-form">
            <div class="form-group">
                <label for="name">Tên sản phẩm:</label>
                <input type="text" id="name" name="name" value="<?php echo $product['name']; ?>">
            </div>

            <div class="form-group">
                <label for="brand">Hãng:</label>
                <input type="text" id="brand" name="brand" value="<?php echo $product['brand']; ?>">
            </div>

            <div class="form-group">
                <label for="price">Giá:</label>
                <input type="number" id="price" name="price" value="<?php echo $product['price']; ?>" min="0" step="1000">
            </div>

            <div class="form-group">
                <label for="stock">Số lượng tồn kho:</label>
                <input type="number" id="stock" name="stock" value="<?php echo $product['stock']; ?>" min="0">
            </div>

            <div class="form-group">
                <label for="image_url">URL hình ảnh:</label>
                <input type="text" id="image_url" name="image_url" value="<?php echo $product['image_url']; ?>">
            </div>

            <div class="form-group">
                <label for="description">Mô tả:</label>
                <textarea id="description" name="description" rows="4"><?php echo $product['description']; ?></textarea>
            </div>

            <div class="form-group">
                <label for="specifications">Thông số kỹ thuật:</label>
                <textarea id="specifications" name="specifications" rows="4"><?php echo $product['specifications']; ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Cập nhật sản phẩm</button>
                <a href="list.php" class="btn-cancel">Hủy</a>
            </div>
        </form>
    </div>
</body>

</html>