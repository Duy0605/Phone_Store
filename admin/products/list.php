<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

require_once '../../db.php';

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm - Admin</title>
    <link rel="stylesheet" href="/Web_dien_thoai/assets/css/style.css">
</head>

<body>
    <div class="admin-header">
        <h1>Quản lý sản phẩm</h1>
        <div class="admin-info">
            <span>Xin chào, <strong><?php echo $_SESSION['admin_username']; ?></strong></span>
            <a href="../logout.php">Đăng xuất</a>
        </div>
    </div>

    <div class="admin-container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="success"><?php echo $_SESSION['message'];
            unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <div class="admin-actions">
            <a href="../dashboard.php">← Quay lại Dashboard</a>
            <a href="add.php" class="btn-add">+ Thêm sản phẩm mới</a>
        </div>

        <h2>Danh sách sản phẩm (<?php echo $result->num_rows; ?>)</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Hãng</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stt = 1;
                    while ($product = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $stt++; ?></td>
                            <td>
                                <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>"
                                    style="width: 60px; height: 60px; object-fit: cover;">
                            </td>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['brand']; ?></td>
                            <td><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</td>
                            <td>
                                <?php if ($product['stock'] < 10): ?>
                                    <span style="color: red;"><?php echo $product['stock']; ?></span>
                                <?php else: ?>
                                    <?php echo $product['stock']; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $product['id']; ?>">Sửa</a> |
                                <a href="delete.php?id=<?php echo $product['id']; ?>" class="btn-delete">Xóa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Chưa có sản phẩm nào.</p>
        <?php endif; ?>
    </div>

    <?php $conn->close(); ?>
</body>

</html>