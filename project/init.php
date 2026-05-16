<?php
$message = "";

if (isset($_POST['init'])) {
    $conn = new mysqli("localhost", "root", "");

    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    $conn->query("CREATE DATABASE IF NOT EXISTS db_products CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db("db_products");

    $sqlUsers = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            fullname VARCHAR(100),
            email VARCHAR(100) UNIQUE,
            password VARCHAR(255),
            address VARCHAR(255),
            birthday DATE
        )
    ";

    $sqlProducts = "
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            name VARCHAR(150),
            description TEXT,
            price DECIMAL(10,2),
            created_at DATETIME,
            updated_at DATETIME,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ";

    $conn->query($sqlUsers);
    $conn->query($sqlProducts);

    $message = "Tạo database và bảng thành công!";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khởi tạo dữ liệu</title>
    <link rel="stylesheet" href="includes/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        
        <h2>Khởi tạo cơ sở dữ liệu</h2>

        <p class="auth-sub">
            Khởi tạo cơ sở dữ liệu cho hệ thống quản lý sản phẩm.
        </p>

        <?php if (!empty($message)): ?>
            <div class="success">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <button type="submit" name="init" class="auth-btn">
                Khởi tạo dữ liệu
            </button>
        </form>

        <div class="auth-footer">
            Sau khi khởi tạo xong,
            <a href="signup.php">đăng ký tài khoản</a>
        </div>

    </div>
</div>

</body>
</html>