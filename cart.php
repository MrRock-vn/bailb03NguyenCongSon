<?php
// DÒNG ĐẦU TIÊN
session_start();

// Kiểm tra đăng nhập (nếu cần)
// if (!isset($_SESSION['user'])) {
//     header('Location: login.php');
//     exit();
// }

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Danh sách sản phẩm (hardcode)
$products = [
    1 => [
        'id' => 1,
        'name' => 'iPhone 15 Pro Max',
        'price' => 32990000,
        'image' => '📱',
        'description' => 'Flagship của Apple với chip A17 Pro'
    ],
    2 => [
        'id' => 2,
        'name' => 'MacBook Air M2',
        'price' => 25990000,
        'image' => '💻',
        'description' => 'Laptop siêu mỏng nhẹ, hiệu năng mạnh mẽ'
    ],
    3 => [
        'id' => 3,
        'name' => 'AirPods Pro 2',
        'price' => 6990000,
        'image' => '🎧',
        'description' => 'Tai nghe chống ồn chủ động'
    ],
    4 => [
        'id' => 4,
        'name' => 'Apple Watch Series 9',
        'price' => 11990000,
        'image' => '⌚',
        'description' => 'Đồng hồ thông minh cao cấp'
    ],
    5 => [
        'id' => 5,
        'name' => 'iPad Pro 11"',
        'price' => 22990000,
        'image' => '📱',
        'description' => 'Máy tính bảng chuyên nghiệp'
    ],
    6 => [
        'id' => 6,
        'name' => 'iMac 24"',
        'price' => 34990000,
        'image' => '🖥️',
        'description' => 'All-in-one đầy đủ tính năng'
    ]
];

// Xử lý thêm sản phẩm vào giỏ
if (isset($_GET['add_to_cart'])) {
    $product_id = (int)$_GET['add_to_cart'];
    
    if (isset($products[$product_id])) {
        // Kiểm tra sản phẩm đã có trong giỏ chưa
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity']++;
                $found = true;
                break;
            }
        }
        
        // Nếu chưa có, thêm mới
        if (!$found) {
            $product = $products[$product_id];
            $product['quantity'] = 1;
            $_SESSION['cart'][] = $product;
        }
        
        // Chuyển hướng để tránh F5 gây thêm lại
        header('Location: cart.php?added=' . $product_id);
        exit();
    }
}

// Xử lý xóa sản phẩm khỏi giỏ
if (isset($_GET['remove_from_cart'])) {
    $product_id = (int)$_GET['remove_from_cart'];
    
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            // Đánh lại chỉ mục array
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            break;
        }
    }
    
    header('Location: cart.php?removed=' . $product_id);
    exit();
}

// Xử lý cập nhật số lượng
if (isset($_POST['update_quantity'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity > 0) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                $item['quantity'] = $quantity;
                break;
            }
        }
    }
    
    header('Location: cart.php');
    exit();
}

// Xử lý xóa toàn bộ giỏ hàng
if (isset($_GET['clear_cart'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php?cleared=true');
    exit();
}

// Tính tổng tiền
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Session Demo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .cart-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .cart-count {
            background: white;
            color: #667eea;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-image {
            font-size: 60px;
            text-align: center;
            margin-bottom: 15px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .product-description {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .product-price {
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .add-to-cart-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #00b09b, #96c93d);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        
        .add-to-cart-btn:hover {
            opacity: 0.9;
        }
        
        .cart-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .cart-section h2 {
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .cart-items {
            margin-bottom: 30px;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            gap: 20px;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-image {
            font-size: 40px;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .cart-item-price {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-input {
            width: 60px;
            padding: 5px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .update-btn {
            padding: 5px 10px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .remove-btn {
            padding: 5px 10px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .cart-total {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: right;
        }
        
        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #e74c3c;
        }
        
        .cart-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }
        
        .clear-cart-btn {
            padding: 10px 20px;
            background: #95a5a6;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .checkout-btn {
            padding: 10px 30px;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .session-info {
            background: #fff8e1;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 4px solid #ffc107;
        }
        
        .session-info h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .message {
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            text-align: center;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px;
            color: #666;
        }
        
        .empty-cart-icon {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .footer-links a {
            padding: 10px 20px;
            background: white;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛒 Giỏ hàng với Session</h1>
            <div class="cart-summary">
                <div class="cart-count"><?php echo count($_SESSION['cart']); ?></div>
                <div>
                    <div style="font-size: 12px;">Số lượng sản phẩm</div>
                    <div style="font-size: 20px; font-weight: bold;"><?php echo number_format($total, 0, ',', '.'); ?> đ</div>
                </div>
            </div>
        </div>
        
        <?php if (isset($_GET['added'])): ?>
            <div class="message success">
                ✅ Đã thêm sản phẩm vào giỏ hàng!
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['removed'])): ?>
            <div class="message success">
                ✅ Đã xóa sản phẩm khỏi giỏ hàng!
            </div>
        <?php endif; ?>
        
        <div class="info message">
            <strong>💡 Thử nghiệm Session:</strong>
            <p>1. Thêm sản phẩm vào giỏ → 2. F5 trang → 3. Sản phẩm vẫn còn trong giỏ!</p>
            <p>Session ID: <?php echo session_id(); ?></p>
        </div>
        
        <h2 style="color: #333; margin: 30px 0 20px 0;">🛍️ Danh sách sản phẩm</h2>
        
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image"><?php echo $product['image']; ?></div>
                    <div class="product-name"><?php echo $product['name']; ?></div>
                    <div class="product-description"><?php echo $product['description']; ?></div>
                    <div class="product-price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</div>
                    <a href="cart.php?add_to_cart=<?php echo $product['id']; ?>">
                        <button class="add-to-cart-btn">➕ Thêm vào giỏ</button>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="cart-section">
            <h2>📋 Giỏ hàng của bạn (<?php echo count($_SESSION['cart']); ?> sản phẩm)</h2>
            
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">🛒</div>
                    <h3>Giỏ hàng trống</h3>
                    <p>Hãy thêm sản phẩm từ danh sách bên trên!</p>
                </div>
            <?php else: ?>
                <div class="cart-items">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-image"><?php echo $item['image']; ?></div>
                            <div class="cart-item-details">
                                <div class="cart-item-name"><?php echo $item['name']; ?></div>
                                <div class="cart-item-price"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</div>
                            </div>
                            <div class="cart-item-quantity">
                                <form method="POST" action="" style="display: flex; align-items: center; gap: 10px;">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                                    <button type="submit" name="update_quantity" class="update-btn">Cập nhật</button>
                                </form>
                            </div>
                            <div>
                                <strong><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</strong>
                            </div>
                            <div>
                                <a href="cart.php?remove_from_cart=<?php echo $item['id']; ?>">
                                    <button class="remove-btn">🗑️ Xóa</button>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-total">
                    <div style="font-size: 18px; margin-bottom: 10px;">Tổng cộng:</div>
                    <div class="total-amount"><?php echo number_format($total, 0, ',', '.'); ?> đ</div>
                </div>
                
                <div class="cart-actions">
                    <a href="cart.php?clear_cart=true">
                        <button class="clear-cart-btn">🧹 Xóa giỏ hàng</button>
                    </a>
                    <button class="checkout-btn">💳 Thanh toán</button>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="session-info">
            <h3>🔍 Debug Session Data</h3>
            <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
            <p><strong>Dữ liệu Session:</strong></p>
            <pre style="background: white; padding: 15px; border-radius: 5px; overflow: auto; font-size: 12px;">
<?php 
echo "Giỏ hàng:\n";
print_r($_SESSION['cart']);
?>
            </pre>
            <p><em>Dữ liệu này tồn tại trong phiên làm việc của bạn, sẽ mất khi đóng trình duyệt hoặc đăng xuất.</em></p>
        </div>
        
        <div class="footer-links">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="login.php">🔐 Login</a>
            <a href="register.php">📝 Register</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</body>
</html>