<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | FashionFeet</title>
    <style>
        body {
            background: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .register-container {
            background: white;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 370px;
        }
        .register-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #ff6b6b;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 1rem;
        }
        .register-btn {
            width: 100%;
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .register-btn:hover {
            background: #ff3b3b;
        }
        .login-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #ff6b6b;
            text-decoration: none;
        }
        .login-link:hover {
            text-decoration: underline;
        }
        .home-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #333;
            text-decoration: none;
            font-size: 0.98rem;
        }
        .home-link:hover {
            color: #ff6b6b;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<?php
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'connect.php';
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    // Kiểm tra mật khẩu trùng khớp
    if ($password !== $confirm_password) {
        $msg = "<span style='color:red'>Mật khẩu không trùng khớp!</span>";
    } else {
        // Kiểm tra email hoặc username đã tồn tại
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' OR full_name='$username'");
        if (mysqli_num_rows($check) > 0) {
            $msg = "<span style='color:red'>Email hoặc tên đăng nhập đã tồn tại!</span>";
        } else {
            // Mã hóa mật khẩu
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (full_name, email, password, phone, address) VALUES ('$username', '$email', '$hash', '$phone', '$address')";
            if (mysqli_query($conn, $sql)) {
                $msg = "<span style='color:green'>Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a></span>";
            } else {
                $msg = "<span style='color:red'>Lỗi đăng ký: " . mysqli_error($conn) . "</span>";
            }
        }
    }
}
?>
    <div class="register-container">
        <h2>Sign up for an account</h2>
        <?php if (!empty($msg)) echo "<div style='margin-bottom:15px;text-align:center;'>$msg</div>"; ?>
        <form method="post" action="register.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone number</label>
                <input type="text" id="phone" name="phone" required pattern="[0-9]{10,11}" title="Enter a valid phone number">
            </div>
            <div class="form-group">
                <label for="confirm_password">Re-enter password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="register-btn">Register</button>
        </form>
        <a href="login.php" class="login-link">Already have an account? Sign in</a>
        <a href="index.php" class="home-link">Back to home page</a>
    </div>
</body>
</html>
