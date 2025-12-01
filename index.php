<?php
$page_title = "Trang chủ";
require_once 'partials/header.php';
require_once 'db.php';

// Lấy 6 sản phẩm mới nhất
$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 6";
$result = $conn->query($sql);
?>

<div class="hero-section">
    <h1>Chào mừng đến với Phone Store</h1>
    <p>Cửa hàng điện thoại uy tín - Giá tốt nhất thị trường</p>
    <a href="/Web_dien_thoai/pages/products.php" class="btn-hero">Xem tất cả sản phẩm</a>
</div>

<h2>Sản phẩm mới nhất</h2>

<?php if ($result && $result->num_rows > 0): ?>
    <div class="products-grid">
        <?php while ($product = $result->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo $product['image_url']; ?>" 
                     alt="<?php echo $product['name']; ?>">
                
                <h3><?php echo $product['name']; ?></h3>
                
                <p class="brand"><?php echo $product['brand']; ?></p>
                
                <p class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</p>
                
                <p class="stock">
                    <?php if ($product['stock'] > 0): ?>
                        Còn hàng: <?php echo $product['stock']; ?>
                    <?php else: ?>
                        <span style="color: red;">Hết hàng</span>
                    <?php endif; ?>
                </p>
                
                <div class="product-actions">
                    <a href="/Web_dien_thoai/pages/product_detail.php?id=<?php echo $product['id']; ?>" class="btn-detail">
                        Xem chi tiết
                    </a>
                    
                    <?php if ($product['stock'] > 0): ?>
                        <a href="/Web_dien_thoai/pages/cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn-cart">
                            Thêm vào giỏ
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p>Không có sản phẩm nào.</p>
<?php endif; ?>

<div class="view-all">
    <a href="/Web_dien_thoai/pages/products.php" class="btn-view-all">Xem tất cả sản phẩm →</a>
</div>

<?php
$conn->close();
require_once 'partials/footer.php';
?>