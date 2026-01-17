<?php
require_once 'db_connect.php';

echo "<h1>🔧 Tạo tài khoản demo</h1>";

$demo_users = [
    ['email' => 'admin@example.com', 'password' => 'password123'],
    ['email' => 'user@example.com', 'password' => '123456'],
    ['email' => 'test@example.com', 'password' => 'testpass']
];

foreach ($demo_users as $user) {
    $email = $user['email'];
    $password_hash = password_hash($user['password'], PASSWORD_DEFAULT);
    
    try {
        // Kiểm tra xem email đã tồn tại chưa
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->execute([$email]);
        
        if ($checkStmt->rowCount() > 0) {
            echo "<p>⚠️ Email $email đã tồn tại</p>";
        } else {
            // Thêm user mới
            $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->execute([$email, $password_hash]);
            echo "<p>✅ Đã tạo tài khoản: $email / {$user['password']}</p>";
        }
    } catch (PDOException $e) {
        echo "<p>❌ Lỗi với $email: " . $e->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<h2>📋 Danh sách tài khoản demo:</h2>";
echo "<ul>";
foreach ($demo_users as $user) {
    echo "<li><strong>Email:</strong> {$user['email']} | <strong>Password:</strong> {$user['password']}</li>";
}
echo "</ul>";

echo "<p><a href='login.php'>👉 Đăng nhập ngay</a></p>";
?>