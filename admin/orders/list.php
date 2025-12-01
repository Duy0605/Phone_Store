<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

require_once '../../db.php';

// Lấy danh sách đơn hàng
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng - Admin</title>
    <link rel="stylesheet" href="/Web_dien_thoai/assets/css/style.css">
</head>

<body>
    <div class="admin-header">
        <h1>Quản lý đơn hàng</h1>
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
        </div>

        <h2>Danh sách đơn hàng (<?php echo $result->num_rows; ?>)</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Khách hàng</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stt = 1;
                    while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $stt++; ?></td>
                            <td><?php echo $order['customer_name']; ?></td>
                            <td><?php echo $order['customer_phone']; ?></td>
                            <td><?php echo $order['customer_address']; ?></td>
                            <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</td>
                            <td>
                                <?php
                                $status_text = '';
                                $status_color = '';
                                switch ($order['status']) {
                                    case 'pending':
                                        $status_text = 'Chờ xử lý';
                                        $status_color = 'orange';
                                        break;
                                    case 'confirmed':
                                        $status_text = 'Đã xác nhận';
                                        $status_color = 'blue';
                                        break;
                                    case 'shipping':
                                        $status_text = 'Đang giao';
                                        $status_color = 'purple';
                                        break;
                                    case 'completed':
                                        $status_text = 'Hoàn thành';
                                        $status_color = 'green';
                                        break;
                                    case 'cancelled':
                                        $status_text = 'Đã hủy';
                                        $status_color = 'red';
                                        break;
                                }
                                ?>
                                <span style="color: <?php echo $status_color; ?>; font-weight: bold;">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="detail.php?id=<?php echo $order['id']; ?>">Chi tiết</a> |
                                <a href="delete.php?id=<?php echo $order['id']; ?>" class="btn-delete">Xóa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Chưa có đơn hàng nào.</p>
        <?php endif; ?>
    </div>

    <?php $conn->close(); ?>
</body>

</html>