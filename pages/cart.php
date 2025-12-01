<?php
$page_title = "Giỏ hàng";
require_once '../partials/header.php';
require_once '../db.php';

// Xử lý các hành động
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    // Thêm vào giỏ hàng
    if ($action == 'add' && $product_id > 0) {
        // Lấy thông tin sản phẩm
        $sql = "SELECT * FROM products WHERE id = $product_id AND stock > 0";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $product = $result->fetch_assoc();

            // Nếu sản phẩm đã có trong giỏ, tăng số lượng
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity']++;
            } else {
                // Thêm mới vào giỏ
                $_SESSION['cart'][$product_id] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image_url' => $product['image_url'],
                    'quantity' => 1
                ];
            }
        }
        header('Location: cart.php');
        exit;
    }

    // Xóa khỏi giỏ hàng
    if ($action == 'remove' && $product_id > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        header('Location: cart.php');
        exit;
    }

    // Cập nhật số lượng
    if ($action == 'update' && $product_id > 0) {
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

        if ($quantity > 0 && isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        } elseif ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        }
        header('Location: cart.php');
        exit;
    }

    // Xóa toàn bộ giỏ hàng
    if ($action == 'clear') {
        unset($_SESSION['cart']);
        header('Location: cart.php');
        exit;
    }
}

// Tính tổng tiền
$total = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<h2>Giỏ hàng của bạn</h2>

<?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
    <div class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                    <tr>
                        <td>
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                                alt="<?php echo htmlspecialchars($item['name']); ?>"
                                style="width: 80px; height: 80px; object-fit: cover;">
                        </td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                        <td>
                            <form method="POST" action="cart.php?action=update&id=<?php echo $product_id; ?>"
                                style="display: inline;">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99"
                                    style="width: 60px;">
                                <button type="submit">Cập nhật</button>
                            </form>
                        </td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</td>
                        <td>
                            <a href="cart.php?action=remove&id=<?php echo $product_id; ?>" class="btn-delete-item">
                                Xóa
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align: right;"><strong>Tổng cộng:</strong></td>
                    <td colspan="2"><strong><?php echo number_format($total, 0, ',', '.'); ?> đ</strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="cart-actions">
            <a href="products.php" class="btn-continue">← Tiếp tục mua hàng</a>
            <a href="cart.php?action=clear" class="btn-clear">
                Xóa giỏ hàng
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="cart-empty">
        <p>Giỏ hàng của bạn đang trống.</p>
        <a href="products.php" class="btn-shopping">Mua sắm ngay</a>
    </div>
<?php endif; ?>

<?php
$conn->close();
require_once '../partials/footer.php';
?>