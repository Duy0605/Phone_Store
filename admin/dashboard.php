<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../db.php';

// Thống kê
$total_products = 0;
$monthly_revenue = 0;

// Đếm tổng số sản phẩm
$result = $conn->query("SELECT COUNT(*) as total FROM products");
if ($result) {
    $row = $result->fetch_assoc();
    $total_products = $row['total'];
}

// Tính doanh thu tháng này
$current_month = date('Y-m');
$sql = "SELECT SUM(total_amount) as revenue FROM orders 
        WHERE DATE_FORMAT(created_at, '%Y-%m') = '$current_month'";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $monthly_revenue = $row['revenue'] ? $row['revenue'] : 0;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <link rel="stylesheet" href="/Web_dien_thoai/assets/css/style.css">
</head>

<body>
    <div class="admin-header">
        <h1>Trang quản trị Phone Store</h1>
        <div class="admin-info">
            <span>Xin chào, <strong><?php echo $_SESSION['admin_username']; ?></strong></span>
            <a href="logout.php">Đăng xuất</a>
        </div>
    </div>

    <div class="admin-container">
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Tổng sản phẩm</h3>
                <p class="stat-number"><?php echo $total_products; ?></p>
                <a href="products/list.php">Xem chi tiết →</a>
            </div>

            <div class="stat-card">
                <h3>Doanh thu tháng này</h3>
                <p class="stat-number"><?php echo number_format($monthly_revenue, 0, ',', '.'); ?> đ</p>
                <small><?php echo date('m/Y'); ?></small>
            </div>
        </div>

        <div class="dashboard-menu">
            <h2>Menu quản lý</h2>
            <div class="menu-grid">
                <a href="products/list.php" class="menu-item">
                    <h3>Quản lý sản phẩm</h3>
                    <p>Thêm, sửa, xóa sản phẩm</p>
                </a>

                <a href="orders/list.php" class="menu-item">
                    <h3>Quản lý đơn hàng</h3>
                    <p>Xem và quản lý đơn hàng</p>
                </a>

                <a href="/Web_dien_thoai/index.php" class="menu-item">
                    <h3>Về trang chủ</h3>
                    <p>Xem giao diện người dùng</p>
                </a>
            </div>
        </div>
    </div>
</body>

</html>