<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập | FashionFeet</title>
    <style>
        body {
            background: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-container {
            background: white;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 350px;
        }
        .login-container h2 {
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
        .login-btn {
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
        .login-btn:hover {
            background: #ff3b3b;
        }
        .register-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #ff6b6b;
            text-decoration: none;
        }
        .register-link:hover {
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
    session_start();
    $msg = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require 'connect.php';
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        // Tìm user theo tên đăng nhập hoặc email
        $query = "SELECT * FROM users WHERE full_name='$username' OR email='$username'";
        $result = mysqli_query($conn, $query);
        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['full_name'] = $row['full_name'];
                $msg = "<span style='color:green'>Login successful! Redirecting...</span>";
                echo "<script>setTimeout(function(){window.location='index.php';}, 1200);</script>";
            } else {
                $msg = "<span style='color:red'>Wrong password!</span>";
            }
        } else {
            $msg = "<span style='color:red'>Account does not exist!</span>";
        }
    }
    ?>
    <div class="login-container">
        <h2>Log in</h2>
        <?php if (!empty($msg)) echo "<div style='margin-bottom:15px;text-align:center;'>$msg</div>"; ?>
        <form method="post" action="login.php">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="login-btn">Log in</button>
        </form>
        <a href="register.php" class="register-link">Don't have an account? Sign up</a>
        <a href="index.php" class="home-link">Back to home page</a>
    </div>
</body>
</html>
