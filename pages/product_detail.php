<?php
require_once '../db.php';

// Lấy ID sản phẩm từ URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: products.php');
    exit;
}

// Lấy thông tin sản phẩm
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    header('Location: products.php');
    exit;
}

$product = $result->fetch_assoc();
$page_title = $product['name'];
require_once '../partials/header.php';
?>

<div class="product-detail">
    <div class="product-detail-grid">
        <!-- Ảnh sản phẩm -->
        <div class="product-image">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="product-info">
            <h2><?php echo htmlspecialchars($product['name']); ?></h2>

            <p class="brand">
                <strong>Hãng:</strong> <?php echo htmlspecialchars($product['brand']); ?>
            </p>

            <p class="price">
                <strong>Giá:</strong>
                <span class="price-value"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</span>
            </p>

            <p class="stock">
                <strong>Tình trạng:</strong>
                <?php if ($product['stock'] > 0): ?>
                    <span style="color: green;">Còn hàng (<?php echo $product['stock']; ?> sản phẩm)</span>
                <?php else: ?>
                    <span style="color: red;">Hết hàng</span>
                <?php endif; ?>
            </p>

            <div class="description">
                <h3>Mô tả sản phẩm:</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

            <?php if (!empty($product['specifications'])): ?>
                <div class="specifications">
                    <h3>Thông số kỹ thuật:</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['specifications'])); ?></p>
                </div>
            <?php endif; ?>

            <div class="product-actions">
                <a href="products.php" class="btn-back">← Quay lại danh sách</a>

                <?php if ($product['stock'] > 0): ?>
                    <a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn-cart">
                        Thêm vào giỏ hàng
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once '../partials/footer.php';
?>