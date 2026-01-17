<?php
// LUÔN ĐẶT session_start() Ở DÒNG ĐẦU TIÊN
// KHÔNG được có khoảng trắng, echo, HTML trước nó
session_start();

// Nếu đã đăng nhập, chuyển hướng thẳng đến dashboard
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit();
}

require_once 'db_connect.php';

$error = '';

// Xử lý khi form được submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Vui lòng nhập email và mật khẩu!";
    } else {
        try {
            // Tìm user theo email
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // SO SÁNH MẬT KHẨU - QUAN TRỌNG!
                if (password_verify($password, $user['password'])) {
                    // Đăng nhập thành công
                    $_SESSION['user'] = $user['email'];
                    $_SESSION['user_id'] = $user['id'];
                    
                    // Chuyển hướng đến dashboard
                    header('Location: dashboard.php');
                    exit(); // LUÔN có exit() sau header()
                } else {
                    $error = "❌ Sai email hoặc mật khẩu!";
                }
            } else {
                $error = "❌ Sai email hoặc mật khẩu!";
            }
        } catch (PDOException $e) {
            $error = "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 400px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .logo p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #6a11cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #f5c6cb;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
        }
        
        .links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .links a {
            color: #6a11cb;
            text-decoration: none;
            font-weight: 600;
            margin: 0 10px;
        }
        
        .links a:hover {
            text-decoration: underline;
        }
        
        .remember {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .remember input {
            margin-right: 8px;
        }
        
        .demo-accounts {
            background-color: #f0f8ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
        }
        
        .demo-accounts h3 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .demo-accounts ul {
            list-style: none;
            padding-left: 0;
        }
        
        .demo-accounts li {
            margin-bottom: 5px;
            color: #666;
        }
        
        .security-note {
            font-size: 12px;
            color: #666;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo">
                <h1>🔐 Đăng nhập</h1>
                <p>Chào mừng bạn trở lại!</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">📧 Email:</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                           required placeholder="example@email.com">
                </div>
                
                <div class="form-group">
                    <label for="password">🔒 Mật khẩu:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="remember">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ghi nhớ đăng nhập</label>
                </div>
                
                <button type="submit" class="btn">🚀 Đăng nhập</button>
            </form>
            
            <div class="links">
                <a href="register.php">📝 Đăng ký tài khoản</a>
                <a href="forgot_password.php">🔓 Quên mật khẩu?</a>
            </div>
            
            <div class="demo-accounts">
                <h3>👨‍💻 Tài khoản demo (tạo trước):</h3>
                <ul>
                    <li>Email: <strong>admin@example.com</strong></li>
                    <li>Mật khẩu: <strong>password123</strong></li>
                </ul>
                <p><em>Chạy file create_demo_users.php để tạo tài khoản demo</em></p>
            </div>
            
            <div class="security-note">
                <p>✅ Mật khẩu được xác thực bằng <code>password_verify()</code></p>
            </div>
        </div>
    </div>
</body>
</html>