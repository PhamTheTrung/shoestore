<?php
// Bắt đầu session và kết nối CSDL
session_start();
require 'connect.php';

// Kiểm tra xem người dùng đã đăng nhập hay chưa
$isLogin = isset($_SESSION['user_id']);

// Tính tổng số lượng sản phẩm trong giỏ hàng
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your cart | FashionFeet</title>
    <style>
        :root { --primary: #121212; --secondary: #ff6b6b; --light: #f8f9fa; --dark: #212529; --gray: #6c757d; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f5f5f5; color: var(--dark); line-height: 1.6; }
        header { background-color: white; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); position: sticky; top: 0; z-index: 100; }
        .header-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: var(--primary); text-decoration: none; display: flex; align-items: center; }
        .logo-icon { margin-right: 10px; color: var(--secondary); font-size: 28px; }
        nav ul { display: flex; list-style: none; }
        nav ul li { margin-left: 25px; }
        nav ul li a { text-decoration: none; color: var(--dark); font-weight: 500; transition: color 0.3s; }
        nav ul li a:hover { color: var(--secondary); }
        .cart-icon { position: relative; }
        .cart-count { position: absolute; top: -8px; right: -8px; background-color: var(--secondary); color: white; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 12px; }
        .header-btn { background-color: var(--secondary); color: white !important; padding: 8px 18px; border-radius: 20px; font-weight: bold; margin-left: 8px; text-decoration: none; }
        
        /* Cart Page Specific Styles */
        .cart-container { max-width: 1000px; margin: 40px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .cart-container h1 { text-align: center; margin-bottom: 30px; font-size: 2rem; }
        .cart-item { display: grid; grid-template-columns: 100px 3fr 1.5fr 1fr 0.5fr; gap: 20px; align-items: center; padding: 15px 0; border-bottom: 1px solid #eee; }
        .cart-item img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
        .cart-item-info h3 { margin: 0; font-size: 1.1rem; }
        .cart-item-info p { color: var(--gray); }
        .cart-item .price, .cart-item .quantity, .cart-item .total { font-size: 1.1rem; text-align: right; }
        .remove-btn { background: none; border: none; color: var(--secondary); font-size: 1.2rem; cursor: pointer; }
        .cart-summary { margin-top: 30px; text-align: right; }
        .cart-summary h2 { font-size: 1.5rem; margin-bottom: 20px; }
        .checkout-btn { background-color: var(--primary); color: white; padding: 15px 40px; border-radius: 5px; text-decoration: none; font-weight: bold; transition: background-color 0.3s; border: none; cursor: pointer; font-size: 1.1rem; }
        .checkout-btn:hover { background-color: #333; }
        .empty-cart { text-align: center; padding: 50px; }
        .empty-cart p { font-size: 1.2rem; margin-bottom: 20px; }
        .empty-cart a { color: var(--secondary); text-decoration: underline; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-shoe-prints logo-icon"></i>
                FashionFeet
            </a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#products">Product</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon">
                                        <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        </a>
                    </li>
                    
                    <?php if (!$isLogin): ?>
                        <li><a href="login.php" class="header-btn">Login</a></li>
                    <?php else: ?>
                        <li style="display:flex;align-items:center;">
                            <span style="font-weight:bold;color:#ff6b6b;">Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="cart-container">
        <h1>Your cart</h1>
        <?php if (!empty($_SESSION['cart'])): ?>
            <?php
            $total_price = 0;
            ?>
            <div class="cart-header">
                </div>
            <div class="cart-items-list">
                <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                    <?php
                    $sub_total = $item['price'] * $item['quantity'];
                    $total_price += $sub_total;
                    ?>
                    <div class="cart-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="cart-item-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                        <span class="price"><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</span>
                        <span class="total"><b><?php echo number_format($sub_total, 0, ',', '.'); ?>đ</b></span>
                        <form action="cart_actions.php" method="post">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <button type="submit" class="remove-btn"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h2>Total: <?php echo number_format($total_price, 0, ',', '.'); ?>đ</h2>
                <form action="cart_actions.php" method="post">
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="checkout-btn">Make payment</button>
                </form>
            </div>

        <?php else: ?>
            <div class="empty-cart">
                <p>Your cart is empty.</p>
                <a href="index.php#products">Start shopping now!</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>