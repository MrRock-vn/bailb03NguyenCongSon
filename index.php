<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Lab 3</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .header h1 {
            color: #333;
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 18px;
        }
        
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .card h3 {
            margin-bottom: 10px;
        }
        
        .session-status {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .session-status h3 {
            margin-bottom: 10px;
            color: #1976d2;
        }
        
        .instructions {
            background: #fff8e1;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .instructions h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .instructions ol {
            margin-left: 20px;
        }
        
        .instructions li {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 Lab 3: Session & Authentication</h1>
            <p>Thực hành Đăng ký, Đăng nhập và Quản lý Session</p>
        </div>
        
        <div class="cards">
            <a href="register.php" class="card">
                <div class="card-icon">📝</div>
                <h3>Đăng ký</h3>
                <p>Tạo tài khoản mới với password_hash()</p>
            </a>
            
            <a href="login.php" class="card">
                <div class="card-icon">🔐</div>
                <h3>Đăng nhập</h3>
                <p>Đăng nhập với password_verify()</p>
            </a>
            
            <a href="dashboard.php" class="card">
                <div class="card-icon">🏠</div>
                <h3>Dashboard</h3>
                <p>Trang quản trị được bảo vệ</p>
            </a>
            
            <a href="cart.php" class="card">
                <div class="card-icon">🛒</div>
                <h3>Giỏ hàng</h3>
                <p>Demo Session Array</p>
            </a>
        </div>
        
        <div class="session-status">
            <h3>🔍 Trạng thái Session hiện tại:</h3>
            <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
            <p><strong>Đã đăng nhập:</strong> <?php echo isset($_SESSION['user']) ? '✅ Yes - ' . $_SESSION['user'] : '❌ No'; ?></p>
            <p><strong>Giỏ hàng:</strong> <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) . ' sản phẩm' : 'Trống'; ?></p>
        </div>
        
        <div class="instructions">
            <h3>📚 Hướng dẫn thực hành:</h3>
            <ol>
                <li>Chạy <a href="create_demo_users.php">create_demo_users.php</a> để tạo tài khoản demo</li>
                <li>Đăng ký tài khoản mới ở trang Register</li>
                <li>Đăng nhập và vào Dashboard</li>
                <li>Thử F5 trang Dashboard - Session giữ đăng nhập</li>
                <li>Copy link Dashboard vào trình duyệt ẩn danh - Sẽ chuyển về Login</li>
                <li>Thử thêm sản phẩm vào Giỏ hàng và F5 trang</li>
                <li>Đăng xuất và đăng nhập lại</li>
            </ol>
        </div>
    </div>
</body>
</html>