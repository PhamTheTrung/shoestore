<?php
// Nhúng tệp kết nối cơ sở dữ liệu
require 'connect.php';
session_start();

// --- LOGIC XỬ LÝ THÊM, SỬA, XÓA NGƯỜI DÙNG ---

$action = $_GET['action'] ?? '';
$user_id = $_GET['id'] ?? 0;
$edit_user = null;

// Xử lý Thêm/Cập nhật người dùng (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone']; // Lấy dữ liệu số điện thoại
    $password = $_POST['password'];
    $address = $_POST['address'];
    $id_to_update = $_POST['user_id'] ?? 0;

    // Cập nhật người dùng
    if ($id_to_update > 0) {
        // Chỉ cập nhật mật khẩu nếu trường mật khẩu không trống
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, password = ?, address = ? WHERE user_id = ?");
            $stmt->bind_param("sssssi", $full_name, $email, $phone, $hashed_password, $address, $id_to_update);
        } else {
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, address = ? WHERE user_id = ?");
            $stmt->bind_param("ssssi", $full_name, $email, $phone, $address, $id_to_update);
        }
        $stmt->execute();
    } 
    // Thêm người dùng mới
    else {
        // Mật khẩu là bắt buộc khi thêm mới
        if (empty($password)) {
            die("Mật khẩu là bắt buộc khi tạo người dùng mới.");
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $full_name, $email, $phone, $hashed_password, $address);
        $stmt->execute();
    }
    $stmt->close();
    header("Location: admin_users.php"); // Tải lại trang để thấy thay đổi
    exit();
}

// Xử lý Xóa người dùng (GET request)
if ($action === 'delete' && $user_id > 0) {
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_users.php");
    exit();
}

// Lấy thông tin người dùng cần Sửa để điền vào form (GET request)
if ($action === 'edit' && $user_id > 0) {
    // Thêm phone_number vào câu lệnh SELECT
    $stmt = $conn->prepare("SELECT user_id, full_name, email, phone, address FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_user = $result->fetch_assoc();
    $stmt->close();
}

// Lấy tất cả người dùng để hiển thị trong bảng
// Thêm phone_number vào câu lệnh SELECT
$users = $conn->query("SELECT user_id, full_name, email, phone, address FROM users ORDER BY user_id DESC");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | FashionFeet Admin</title>
    <style>
        :root { --primary: #121212; --secondary: #ff6b6b; --light: #f8f9fa; --gray: #6c757d; --info: #17a2b8; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; color: var(--primary); margin: 0; padding: 0; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1, h2 { color: var(--primary); }
        h1 { text-align: center; border-bottom: 2px solid var(--info); padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: var(--primary); color: white; }
        tr:nth-child(even) { background-color: var(--light); }
        .actions a { color: var(--info); text-decoration: none; font-weight: bold; margin-right: 15px; }
        .actions a.delete { color: var(--secondary); }
        .actions a:hover { text-decoration: underline; }
        .form-container { background-color: var(--light); padding: 25px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #eee; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc; box-sizing: border-box; }
        .btn { background-color: var(--info); color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn:hover { opacity: 0.9; }
        .btn-cancel { background-color: var(--gray); margin-left: 10px; }
        .btn-main { background-color: var(--secondary); }
        .nav-buttons { text-align: center; margin-bottom: 25px; }
        .nav-buttons .btn { margin: 0 10px; }
        .password-note { font-size: 0.8em; color: var(--gray); }
    </style>
</head>
<body>

    <div class="container">
        <h1>👥 User Management FashionFeet</h1>
        
        <div class="nav-buttons">
            <a href="index.php" class="btn">🏠 Back to Home</a>
            <a href="admin_products.php" class="btn btn-main">👟 Product Management</a>
        </div>

        <div class="form-container">
            <h2><?php echo $edit_user ? 'Cập nhật thông tin người dùng' : 'Thêm người dùng mới'; ?></h2>
            <form action="admin_users.php" method="post">
                <input type="hidden" name="user_id" value="<?php echo $edit_user['user_id'] ?? 0; ?>">

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($edit_user['full_name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($edit_user['email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($edit_user['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" <?php if (!$edit_user) echo 'required'; ?>>
                    <?php if ($edit_user): ?>
                        <p class="password-note">Leave blank if you do not want to change your password.</p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($edit_user['address'] ?? ''); ?>">
                </div>
                
                <button type="submit" class="btn"><?php echo $edit_user ? 'Cập nhật' : 'Thêm người dùng'; ?></button>
                <?php if ($edit_user): ?>
                    <a href="admin_users.php" class="btn btn-cancel">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <h2>List of users</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone number</th> <th>Address</th>
                    <th>Act</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users->num_rows > 0): ?>
                    <?php while($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td> <td><?php echo htmlspecialchars($user['address']); ?></td>
                            <td class="actions">
                                <a href="admin_users.php?action=edit&id=<?php echo $user['user_id']; ?>">Fix</a>
                                <a href="admin_users.php?action=delete&id=<?php echo $user['user_id']; ?>" class="delete" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này không?');">Erase</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">No users yet.</td> </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
<?php
$conn->close();
?>