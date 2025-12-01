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

// Kiểm tra xem sản phẩm có trong đơn hàng không
$check_sql = "SELECT COUNT(*) as total FROM order_items WHERE product_id = $product_id";
$check_result = $conn->query($check_sql);
$check_row = $check_result->fetch_assoc();

if ($check_row['total'] > 0) {
    $_SESSION['message'] = 'Không thể xóa! Sản phẩm này đang có trong đơn hàng.';
} else {
    // Xóa sản phẩm
    $sql = "DELETE FROM products WHERE id = $product_id";

    if ($conn->query($sql)) {
        $_SESSION['message'] = 'Xóa sản phẩm thành công!';
    } else {
        $_SESSION['message'] = 'Lỗi: ' . $conn->error;
    }
}

$conn->close();

// Chuyển về trang danh sách
header('Location: list.php');
exit;
?>