<?php
// Bắt đầu session và kết nối CSDL
session_start();
require 'connect.php';

// --- BẢO MẬT ---
// Bắt buộc người dùng phải đăng nhập. Nếu không, chuyển về trang đăng nhập.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Lấy thông tin cần thiết từ session
$isLogin = true; // Chắc chắn là đã đăng nhập
$user_id = $_SESSION['user_id'];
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
    <title>Order history | FashionFeet</title>
    <style>
        :root { --primary: #121212; --secondary: #ff6b6b; --light: #f8f9fa; --dark: #212529; --gray: #6c757d; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f5f5f5; color: var(--dark); line-height: 1.6; }
        header { background-color: white; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); position: sticky; top: 0; z-index: 100; }
        .header-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: var(--primary); text-decoration: none; display: flex; align-items: center; }
        .logo-icon { margin-right: 10px; color: var(--secondary); font-size: 28px; }
        nav ul { display: flex; list-style: none; align-items: center; }
        nav ul li { margin-left: 25px; }
        nav ul li a { text-decoration: none; color: var(--dark); font-weight: 500; transition: color 0.3s; }
        nav ul li a:hover { color: var(--secondary); }
        .cart-icon { position: relative; }
        .cart-count { position: absolute; top: -8px; right: -8px; background-color: var(--secondary); color: white; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 12px; }
        .header-btn { background-color: var(--secondary); color: white !important; padding: 8px 18px; border-radius: 20px; font-weight: bold; margin-left: 8px; text-decoration: none; }
        
        /* Orders Page Specific Styles */
        .orders-container { max-width: 1000px; margin: 40px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .orders-container h1 { text-align: center; margin-bottom: 30px; font-size: 2rem; }
        .orders-table { width: 100%; border-collapse: collapse; }
        .orders-table th, .orders-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .orders-table th { background-color: #f8f9fa; }
        .orders-table td.status-pending { color: #ffc107; font-weight: bold; }
        .orders-table td.status-completed { color: #28a745; font-weight: bold; }
        .orders-table td.status-cancelled { color: #dc3545; font-weight: bold; }
        .no-orders { text-align: center; padding: 50px; }
        .no-orders p { font-size: 1.2rem; margin-bottom: 20px; }
        .no-orders a { color: var(--secondary); text-decoration: underline; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">
                <i class="fas fa-shoe-prints logo-icon"></i> FashionFeet
            </a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#products">Product</a></li>
                    <?php if ($isLogin): ?>
                        <li><a href="orders.php"><b>Order</b></a></li>
                    <?php endif; ?>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        </a>
                    </li>
                    <?php if ($isLogin): ?>
                        <li style="display:flex;align-items:center;font-weight:bold;color:#ff6b6b;">
                            <span>Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                            <form method="post" action="index.php" style="margin-left:12px;">
                                <button type="submit" name="logout" class="header-btn" style="background:#ff3b3b; color:#fff; border:none; border-radius:20px; padding:8px 18px; font-weight:bold; cursor:pointer;">Đăng xuất</button>
                            </form>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="orders-container">
        <h1>Order history</h1>
        <?php
        // Chuẩn bị và thực thi câu lệnh SQL để lấy đơn hàng của người dùng
        $stmt = $conn->prepare("SELECT order_id, order_date, total_amount, status FROM orders WHERE user_id = ? ORDER BY order_date DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0):
        ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order code</th>
                        <th>Date booked</th>
                        <th>Total amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($order['order_date'])); ?></td>
                            <td><b><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>đ</b></td>
                            <td class="status-<?php echo strtolower(htmlspecialchars($order['status'])); ?>">
                                <?php echo htmlspecialchars($order['status']); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-orders">
                <p>You have no orders yet.</p>
                <a href="index.php#products">Start shopping now!</a>
            </div>
        <?php endif; 
        $stmt->close();
        $conn->close();
        ?>
    </main>
</body>
</html>