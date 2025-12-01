<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Phone Store' : 'Phone Store'; ?></title>
    <link rel="stylesheet" href="/Web_dien_thoai/assets/css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1><a href="/Web_dien_thoai/index.php">Phone Store</a></h1>
                <nav>
                    <ul>
                        <li><a href="/Web_dien_thoai/index.php">Trang chủ</a></li>
                        <li><a href="/Web_dien_thoai/pages/products.php">Sản phẩm</a></li>
                        <li><a href="/Web_dien_thoai/pages/cart.php">Giỏ hàng</a></li>
                        <li><a href="/Web_dien_thoai/admin/login.php">Quản trị</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'home-page' : ''; ?>">
        <div class="container">