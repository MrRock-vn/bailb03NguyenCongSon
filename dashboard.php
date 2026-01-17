<?php
// DÒNG ĐẦU TIÊN: session_start()
// KHÔNG có bất kỳ khoảng trắng hay echo nào trước
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    // CHUYỂN HƯỚNG nếu chưa đăng nhập
    header('Location: login.php');
    exit(); // QUAN TRỌNG: phải có exit()
}

// Lấy thông tin user
$email = $_SESSION['user'];
$user_id = $_SESSION['user_id'] ?? 0;

// Thời gian đăng nhập
if (!isset($_SESSION['login_time'])) {
    $_SESSION['login_time'] = time();
}
$login_time = $_SESSION['login_time'];
$current_time = time();
$duration = $current_time - $login_time;
$duration_formatted = gmdate("H:i:s", $duration);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Trang quản trị</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo h1 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: white;
            color: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .welcome-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .welcome-section h2 {
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .stat-content h3 {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .stat-content .number {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            color: #667eea;
        }
        
        .menu-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .menu-card h3 {
            margin-bottom: 10px;
        }
        
        .menu-card p {
            color: #666;
            font-size: 14px;
        }
        
        .session-info {
            background: #fff8e1;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 4px solid #ffc107;
        }
        
        .session-info h3 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .session-info p {
            margin-bottom: 5px;
            color: #666;
        }
        
        .danger-zone {
            background: #ffebee;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 4px solid #f44336;
        }
        
        .danger-zone h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .danger-btn {
            background: #f44336;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            color: #666;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .container {
                padding: 0 15px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <h1>🚀 Dashboard</h1>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($email, 0, 1)); ?>
                </div>
                <div>
                    <strong><?php echo htmlspecialchars($email); ?></strong>
                    <div style="font-size: 12px;">ID: <?php echo $user_id; ?></div>
                </div>
                <a href="logout.php" class="logout-btn">🚪 Đăng xuất</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome-section">
            <h2>👋 Xin chào, <?php echo htmlspecialchars($email); ?>!</h2>
            <p>Chào mừng bạn đến với trang quản trị. Đây là khu vực được bảo vệ bằng Session.</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #e3f2fd; color: #1976d2;">👤</div>
                <div class="stat-content">
                    <h3>Người dùng</h3>
                    <div class="number">1</div>
                    <p>Bạn đang đăng nhập</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #f3e5f5; color: #7b1fa2;">⏰</div>
                <div class="stat-content">
                    <h3>Thời gian đăng nhập</h3>
                    <div class="number"><?php echo $duration_formatted; ?></div>
                    <p>giờ:phút:giây</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #e8f5e8; color: #388e3c;">🔒</div>
                <div class="stat-content">
                    <h3>Trạng thái</h3>
                    <div class="number" style="color: #388e3c;">Đã đăng nhập</div>
                    <p>Session đang hoạt động</p>
                </div>
            </div>
        </div>
        
        <div class="menu-grid">
            <a href="cart.php" class="menu-card">
                <div class="menu-icon">🛒</div>
                <h3>Giỏ hàng</h3>
                <p>Quản lý giỏ hàng với Session</p>
            </a>
            
            <a href="profile.php" class="menu-card">
                <div class="menu-icon">👤</div>
                <h3>Hồ sơ</h3>
                <p>Xem và chỉnh sửa thông tin</p>
            </a>
            
            <a href="settings.php" class="menu-card">
                <div class="menu-icon">⚙️</div>
                <h3>Cài đặt</h3>
                <p>Tùy chỉnh hệ thống</p>
            </a>
            
            <a href="reports.php" class="menu-card">
                <div class="menu-icon">📊</div>
                <h3>Báo cáo</h3>
                <p>Xem báo cáo thống kê</p>
            </a>
        </div>
        
        <div class="session-info">
            <h3>📋 Thông tin Session</h3>
            <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user']); ?></p>
            <p><strong>Thời gian đăng nhập:</strong> <?php echo date('H:i:s', $login_time); ?></p>
            <p><strong>Thời gian hiện tại:</strong> <?php echo date('H:i:s'); ?></p>
            <p><strong>Đã online:</strong> <?php echo $duration_formatted; ?></p>
        </div>
        
        <div class="danger-zone">
            <h3>⚠️ Khu vực nguy hiểm</h3>
            <p>Thử copy link này và mở trong trình duyệt ẩn danh (Incognito):</p>
            <p style="background: #fff; padding: 10px; border-radius: 5px; font-family: monospace;">
                http://<?php echo $_SERVER['HTTP_HOST']; ?><?php echo $_SERVER['REQUEST_URI']; ?>
            </p>
            <p><em>Trình duyệt ẩn danh sẽ không có session, nên sẽ tự động chuyển về trang login!</em></p>
            <form action="logout.php" method="POST" style="margin-top: 15px;">
                <button type="submit" class="danger-btn">🚫 Đăng xuất ngay</button>
            </form>
        </div>
    </div>
    
    <div class="footer">
        <p>© 2024 Hệ thống quản trị. Phiên bản 1.0 | Session ID: <?php echo substr(session_id(), 0, 10); ?>...</p>
    </div>
</body>
</html>