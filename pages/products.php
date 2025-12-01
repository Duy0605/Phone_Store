<?php
$page_title = "Danh sách sản phẩm";
require_once '../partials/header.php';
require_once '../db.php';

// Lấy danh sách sản phẩm từ database
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<h2>Danh sách sản phẩm</h2>

<?php if ($result && $result->num_rows > 0): ?>
    <div class="products-grid">
        <?php while ($product = $result->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>">

                <h3><?php echo htmlspecialchars($product['name']); ?></h3>

                <p class="brand"><?php echo htmlspecialchars($product['brand']); ?></p>

                <p class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</p>

                <p class="stock">
                    <?php if ($product['stock'] > 0): ?>
                        Còn hàng: <?php echo $product['stock']; ?>
                    <?php else: ?>
                        <span style="color: red;">Hết hàng</span>
                    <?php endif; ?>
                </p>

                <div class="product-actions">
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-detail">
                        Xem chi tiết
                    </a>

                    <?php if ($product['stock'] > 0): ?>
                        <a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn-cart">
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

<?php
$conn->close();
require_once '../partials/footer.php';
?>