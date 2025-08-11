<?php
// Bắt đầu session và kết nối CSDL
session_start();
require 'connect.php';

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Kiểm tra xem có hành động được gửi lên không
if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        // --- TRƯỜNG HỢP: THÊM SẢN PHẨM VÀO GIỎ ---
        case 'add':
            if (isset($_POST['product_id'])) {
                $product_id = $_POST['product_id'];

                // Lấy thông tin sản phẩm từ CSDL
                $stmt = $conn->prepare("SELECT product_name, price, image_url FROM products WHERE product_id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $product = $result->fetch_assoc();

                if ($product) {
                    // Nếu sản phẩm đã có trong giỏ, tăng số lượng
                    if (isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id]['quantity']++;
                    } else {
                        // Nếu chưa có, thêm mới vào giỏ với số lượng là 1
                        $_SESSION['cart'][$product_id] = [
                            'name' => $product['product_name'],
                            'price' => $product['price'],
                            'image' => $product['image_url'],
                            'quantity' => 1
                        ];
                    }
                }
                $stmt->close();
            }
            // Chuyển hướng về trang sản phẩm sau khi thêm
            header('Location: index.php#products');
            exit;

        // --- TRƯỜNG HỢP: XÓA SẢN PHẨM KHỎI GIỎ ---
        case 'remove':
            if (isset($_POST['product_id']) && isset($_SESSION['cart'][$_POST['product_id']])) {
                unset($_SESSION['cart'][$_POST['product_id']]);
            }
            // Chuyển hướng về trang giỏ hàng
            header('Location: cart.php');
            exit;

        // --- TRƯỜNG HỢP: THANH TOÁN ---
        case 'checkout':
            // 1. Kiểm tra người dùng đã đăng nhập chưa
            if (!isset($_SESSION['user_id'])) {
                // Nếu chưa, chuyển đến trang đăng nhập
                header('Location: login.php');
                exit;
            }

            // 2. Kiểm tra giỏ hàng có trống không
            if (empty($_SESSION['cart'])) {
                header('Location: index.php');
                exit;
            }

            // 3. Tính tổng số tiền
            $total_amount = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total_amount += $item['price'] * $item['quantity'];
            }

            // 4. Lấy user_id từ session
            $user_id = $_SESSION['user_id'];

            // 5. Thêm đơn hàng vào bảng `orders`
            // Status mặc định là 'Pending' và order_date là current_timestamp() như trong CSDL của bạn
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
            $stmt->bind_param("id", $user_id, $total_amount);
            
            if ($stmt->execute()) {
                // Nếu thanh toán thành công, xóa giỏ hàng
                unset($_SESSION['cart']);
                // Thông báo thành công và chuyển về trang chủ
                echo "<script>alert('Thank you for your order! Your order has been received.'); window.location='index.php';</script>";
            } else {
                // Nếu có lối
                echo "<script>alert('An error occurred, the order could not be completed. Please try again.'); window.location='cart.php';</script>";
            }
            $stmt->close();
            $conn->close();
            exit;
    }
}

// Nếu không có hành động nào phù hợp, chuyển về trang chủ
header('Location: index.php');
exit;
?>