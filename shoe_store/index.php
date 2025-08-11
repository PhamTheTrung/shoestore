<?php
// Bắt đầu hoặc tiếp tục một session
require 'connect.php';
session_start();

// Xử lý khi người dùng nhấn nút Đăng xuất
if (isset($_POST['logout'])) {
    session_unset(); // Xóa tất cả các biến session
    session_destroy(); // Hủy session
    // Tải lại trang để cập nhật giao diện
    echo "<script>window.location='index.php';</script>";
    exit;
}

// Kiểm tra xem người dùng đã đăng nhập hay chưa bằng cách xem session 'user_id' có tồn tại không
$isLogin = isset($_SESSION['user_id']);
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
    <title>High End Sneakers | FashionFeet</title>
    <style>
        /* Reset CSS và font chữ */
        :root {
            --primary: #121212;
            --secondary: #ff6b6b;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: var(--dark);
            line-height: 1.6;
        }
        
        /* Header */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            margin-right: 10px;
            color: var(--secondary);
            font-size: 28px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 25px;
        }
        
        nav ul li a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav ul li a:hover {
            color: var(--secondary);
        }
        
        .cart-icon {
            position: relative;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        /* Hero Banner */
        .hero {
            background-color: var(--primary);
            color: white;
            padding: 60px 20px;
            text-align: center;
            margin-bottom: 40px;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .cta-button {
            display: inline-block;
            background-color: var(--secondary);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }
        
        /* Products Section */
        .products {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .section-title h2 {
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1.1rem;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--secondary);
            margin-bottom: 15px;
            display: block;
        }
        
        .add-to-cart {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
            text-align: center;
            border: none;
        }
        
        .add-to-cart:hover {
            background-color: #333;
        }
        
        /* About Section */
        .about {
            background-color: white;
            padding: 60px 20px;
            margin-bottom: 40px;
        }
        
        .about-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            align-items: center;
        }
        
        .about-text h2 {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        
        .about-text p {
            margin-bottom: 15px;
            color: var(--gray);
        }
        
        .about-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Footer */
        footer {
            background-color: var(--primary);
            color: white;
            padding: 60px 20px 20px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--secondary);
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: var(--secondary);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-icons a {
            color: white;
            font-size: 1.2rem;
            transition: color 0.3s;
        }
        
        .social-icons a:hover {
            color: var(--secondary);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                padding: 15px;
            }
            
            nav ul {
                margin-top: 20px;
            }
            
            nav ul li {
                margin: 0 10px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 480px) {
            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            nav ul li {
                margin: 5px 10px;
            }
            
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .product-grid {
                grid-template-columns: 1fr;
            }
             .header-btn {
            background-color: var(--secondary);
            color: white !important;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: bold;
            margin-left: 8px;
            transition: background 0.3s, color 0.3s;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(255,107,107,0.08);
        }
        .header-btn:hover {
            background-color: #ff3b3b;
            color: #fff !important;
        }
        }
        :root { --primary: #121212; --secondary: #ff6b6b; --light: #f8f9fa; --dark: #212529; --gray: #6c757d; } * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; } body { background-color: #f5f5f5; color: var(--dark); line-height: 1.6; } header { background-color: white; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); position: sticky; top: 0; z-index: 100; } .header-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 20px; } .logo { font-size: 24px; font-weight: bold; color: var(--primary); text-decoration: none; display: flex; align-items: center; } .logo-icon { margin-right: 10px; color: var(--secondary); font-size: 28px; } nav ul { display: flex; list-style: none; } nav ul li { margin-left: 25px; } nav ul li a { text-decoration: none; color: var(--dark); font-weight: 500; transition: color 0.3s; } nav ul li a:hover { color: var(--secondary); } .cart-icon { position: relative; } .cart-count { position: absolute; top: -8px; right: -8px; background-color: var(--secondary); color: white; border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; font-size: 12px; } .hero { background-color: var(--primary); color: white; padding: 60px 20px; text-align: center; margin-bottom: 40px; } .hero-content { max-width: 800px; margin: 0 auto; } .hero h1 { font-size: 2.5rem; margin-bottom: 20px; } .hero p { font-size: 1.1rem; margin-bottom: 30px; opacity: 0.9; } .cta-button { display: inline-block; background-color: var(--secondary); color: white; padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: bold; transition: transform 0.3s, box-shadow 0.3s; } .cta-button:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4); } .products { max-width: 1200px; margin: 0 auto; padding: 0 20px 40px; } .section-title { text-align: center; margin-bottom: 40px; } .section-title h2 { font-size: 2rem; margin-bottom: 15px; } .section-title p { color: var(--gray); max-width: 600px; margin: 0 auto; } .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; } .product-card { background-color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1); transition: transform 0.3s, box-shadow 0.3s; } .product-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); } .product-image { width: 100%; height: 250px; object-fit: cover; } .product-info { padding: 20px; } .product-title { font-size: 1.1rem; margin-bottom: 10px; font-weight: 600; } .product-price { font-size: 1.2rem; font-weight: bold; color: var(--secondary); margin-bottom: 15px; display: block; } .add-to-cart { display: inline-block; background-color: var(--primary); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 500; cursor: pointer; transition: background-color 0.3s; width: 100%; text-align: center; border: none; } .add-to-cart:hover { background-color: #333; } .about { background-color: white; padding: 60px 20px; margin-bottom: 40px; } .about-content { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; align-items: center; } .about-text h2 { font-size: 2rem; margin-bottom: 20px; } .about-text p { margin-bottom: 15px; color: var(--gray); } .about-image { border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); } footer { background-color: var(--primary); color: white; padding: 60px 20px 20px; } .footer-content { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; margin-bottom: 40px; } .footer-column h3 { font-size: 1.2rem; margin-bottom: 20px; color: var(--secondary); } .footer-column ul { list-style: none; } .footer-column ul li { margin-bottom: 10px; } .footer-column ul li a { color: #ddd; text-decoration: none; transition: color 0.3s; } .footer-column ul li a:hover { color: var(--secondary); } .social-icons { display: flex; gap: 15px; margin-top: 15px; } .social-icons a { color: white; font-size: 1.2rem; transition: color 0.3s; } .social-icons a:hover { color: var(--secondary); } .footer-bottom { text-align: center; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); color: #aaa; font-size: 0.9rem; }
        .header-btn { background-color: var(--secondary); color: white !important; padding: 8px 18px; border-radius: 20px; font-weight: bold; margin-left: 8px; transition: background 0.3s, color 0.3s; text-decoration: none; box-shadow: 0 2px 8px rgba(255,107,107,0.08); } .header-btn:hover { background-color: #ff3b3b; color: #fff !important; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<?php
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    echo "<script>window.location='index.php';</script>";
    exit;
}
?>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <a href="#" class="logo">
                <i class="fas fa-shoe-prints logo-icon"></i>
                FashionFeet
            </a>
            <nav>
                <?php
                $isLogin = isset($_SESSION['user_id']);
                ?>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#">Product</a></li>
                    <li><a href="#">Introduce</a></li>
                    <li><a href="#">Contact</a></li>
                    <li>
                                <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        </a>
                    </li>

                    <?php if (!$isLogin): ?>
                        <li><a href="register.php" class="header-btn">Register</a></li>
                        <li><a href="login.php" class="header-btn">Log in</a></li>
                    <?php else: ?>
                        <li><a href="orders.php" style="font-weight:bold;">Order</a></li>
                        
                        <li style="display:flex;align-items:center;font-weight:bold;color:#ff6b6b;">
                            <span>Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                            <form method="post" style="margin-left:12px;">
                                <button type="submit" name="logout" class="header-btn" style="background:#ff3b3b; color:#fff; border:none; border-radius:20px; padding:8px 18px; font-weight:bold; cursor:pointer;">Log out</button>
                            </form>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Banner -->
       
    <section class="hero">
        <div class="hero-content">
            <h1>Latest trendy shoe collection 2023</h1>
            <p>Discover the best shoes with premium quality and reasonable prices</p>
            <a href="#products" class="cta-button">Buy Now</a>
        </div>
    </section>

    <section class="products" id="products">
    <div class="section-title">
        <h2>Featured Products</h2>
        <p>The most popular shoe models today</p>
    </div>
    <div class="product-grid">
        <?php
        // Tạo kết nối mới vì kết nối cũ có thể đã bị đóng
        $conn = mysqli_connect($servername, $username, $password, $database);
        
        $sql = "SELECT product_id, product_name, price, image_url FROM products ORDER BY created_at DESC LIMIT 4";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['product_name']); ?>" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($row['product_name']); ?></h3>
                        <span class="product-price"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</span>
                        
                        <form action="cart_actions.php" method="post">
                            <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                            <input type="hidden" name="action" value="add">
                            <button type="submit" class="add-to-cart">Add to cart</button>
                        </form>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align:center;'>There are no products to display yet..</p>";
        }
        $conn->close();
        ?>
    </div>
</section>
<section class="products">
    <div class="section-title">
        <h2>All products</h2>
        <p>Explore our entire collection</p>
    </div>
    <div class="product-grid">
        <?php
        // 1. Kết nối lại với CSDL để thực hiện truy vấn mới
        $conn = mysqli_connect($servername, $username, $password, $database);

        // 2. Viết câu lệnh SQL để LẤY TẤT CẢ sản phẩm (bỏ đi LIMIT 4)
        $sql_all = "SELECT product_id, product_name, price, image_url FROM products ORDER BY created_at DESC";
        $result_all = $conn->query($sql_all);

        // 3. Kiểm tra và hiển thị tất cả sản phẩm
        if ($result_all->num_rows > 0) {
            while($row_all = $result_all->fetch_assoc()) {
        ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($row_all['image_url']); ?>" alt="<?php echo htmlspecialchars($row_all['product_name']); ?>" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($row_all['product_name']); ?></h3>
                        <span class="product-price"><?php echo number_format($row_all['price'], 0, ',', '.'); ?>đ</span>
                        
                        <form action="cart_actions.php" method="post">
                            <input type="hidden" name="product_id" value="<?php echo $row_all['product_id']; ?>">
                            <input type="hidden" name="action" value="add">
                            <button type="submit" class="add-to-cart">Add to cart</button>
                        </form>
                    </div>
                </div>
                <?php
            } // Kết thúc vòng lặp while
        } else {
            echo "<p style='text-align:center;'>Chưa có sản phẩm nào để hiển thị.</p>";
        }
        // 4. Đóng kết nối sau khi hoàn thành
        $conn->close();
        ?>
    </div>
</section>
    <!-- About Section -->
    <section class="about">
        <div class="about-content">
            <div class="about-text">
                <h2>About our store</h2>
                <p>FashionFeet was founded with the desire to bring customers high quality shoes with fashionable designs and reasonable prices..</p>
                <p>We always update the latest trends and select the best products to serve customers..</p>
                <p>Committed to product quality and 100% satisfaction service.</p>
            </div>
            <div class="about-image">
                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/7dba64c4-7e27-4fb2-b3f8-1a22929a7c86.png" alt="Nội thất cửa hàng giày với kệ gỗ và nhiều mẫu giày được trưng bày">
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>FashionFeet</h3>
                <p>Prestigious fashion shoe store with many years of experience.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Link</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Product</a></li>
                    <li><a href="#">Introduce</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Information</h3>
                <ul>
                    <li><a href="#">Return policy</a></li>
                    <li><a href="#">Buying Guide</a></li>
                    <li><a href="#">Frequently Asked Questions</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Contact</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Nguyễn Văn Linh, Quận 7, TP.HCM</li>
                    <li><i class="fas fa-phone"></i> 0123 456 789</li>
                    <li><i class="fas fa-envelope"></i> info@fashionfeet.com</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>© 2023 FashionFeet. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Cart functionality
        let cartItems = [];
        
        function addToCart(productId) {
            // In a real application, you would likely fetch product details from a database
            let product;
            switch(productId) {
                case 1:
                    product = { id: 1, name: "Sneaker Basic White", price: 1299000 };
                    break;
                case 2:
                    product = { id: 2, name: "Running Pro Black", price: 1599000 };
                    break;
                case 3:
                    product = { id: 3, name: "Basketball High Gray", price: 1899000 };
                    break;
                case 4:
                    product = { id: 4, name: "Casual Navy Blue", price: 1450000 };
                    break;
                default:
                    return;
            }
            
            cartItems.push(product);
            updateCartCount();
            
            // Show notification
            alert(`Đã thêm "${product.name}" vào giỏ hàng!`);
        }
        
        function updateCartCount() {
            document.querySelector('.cart-count').textContent = cartItems.length;
        }
        
        // Mobile menu toggle (could be expanded)
        // Product filtering and search (could be expanded)
        // And many more features...
    </script>
</body>
</html>

