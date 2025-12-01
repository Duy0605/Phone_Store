<?php
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

require_once '../../db.php';

// Lấy ID đơn hàng
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    header('Location: list.php');
    exit;
}

$error = '';
$success = '';

// Lấy thông tin đơn hàng
$sql = "SELECT * FROM orders WHERE id = $order_id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    header('Location: list.php');
    exit;
}

$order = $result->fetch_assoc();

// Lấy chi tiết sản phẩm trong đơn hàng
$sql_items = "SELECT * FROM order_items WHERE order_id = $order_id";
$result_items = $conn->query($sql_items);

// Xử lý cập nhật trạng thái
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $new_status = $_POST['status'];

    $sql_update = "UPDATE orders SET status = '$new_status' WHERE id = $order_id";

    if ($conn->query($sql_update)) {
        $success = 'Cập nhật trạng thái thành công!';
        // Lấy lại thông tin đơn hàng
        $result = $conn->query("SELECT * FROM orders WHERE id = $order_id");
        $order = $result->fetch_assoc();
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
    <title>Chi tiết đơn hàng - Admin</title>
    <link rel="stylesheet" href="/Web_dien_thoai/assets/css/style.css">
</head>

<body>
    <div class="admin-header">
        <h1>Chi tiết đơn hàng #<?php echo $order['id']; ?></h1>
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

        <div class="order-detail">
            <h2>Thông tin khách hàng</h2>
            <table class="info-table">
                <tr>
                    <th>Tên khách hàng:</th>
                    <td><?php echo $order['customer_name']; ?></td>
                </tr>
                <tr>
                    <th>Số điện thoại:</th>
                    <td><?php echo $order['customer_phone']; ?></td>
                </tr>
                <tr>
                    <th>Địa chỉ:</th>
                    <td><?php echo $order['customer_address']; ?></td>
                </tr>
                <tr>
                    <th>Ghi chú:</th>
                    <td><?php echo $order['note'] ? $order['note'] : 'Không có'; ?></td>
                </tr>
                <tr>
                    <th>Ngày đặt:</th>
                    <td><?php echo date('d/m/Y H:i:s', strtotime($order['created_at'])); ?></td>
                </tr>
            </table>

            <h2>Trạng thái đơn hàng</h2>
            <form method="POST" action="" id="status-form">
                <select name="status" id="status-select">
                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Chờ xử lý
                    </option>
                    </option>
                    <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận
                    </option>
                    <option value="shipping" <?php echo $order['status'] == 'shipping' ? 'selected' : ''; ?>>Đang giao
                    </option>
                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Hoàn thành
                    </option>
                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Đã hủy
                    </option>
                </select>
            </form>

            <h2>Sản phẩm trong đơn hàng</h2>
            <?php if ($result_items && $result_items->num_rows > 0): ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $result_items->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $item['product_name']; ?></td>
                                <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo number_format($item['subtotal'], 0, ',', '.'); ?> đ</td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right;"><strong>Tổng cộng:</strong></td>
                            <td><strong><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</strong></td>
                        </tr>
                    </tfoot>
                </table>
            <?php else: ?>
                <p>Không có sản phẩm nào.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>