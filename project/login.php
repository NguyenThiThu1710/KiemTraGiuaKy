<?php
session_start();
include "includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        header("Location: product.php");
        exit;
    } else {
        $message = "Sai email hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="includes/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">

        <h2>Đăng nhập</h2>

        <p class="auth-sub">
            Đăng nhập để quản lý sản phẩm
        </p>

        <?php if (!empty($message)): ?>
            <div class="error">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Email</label>
                <input 
                    type="email" 
                    name="email" 
                    placeholder="Nhập email"
                    required
                >
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Nhập mật khẩu"
                    required
                >
            </div>

            <button type="submit" class="auth-btn">
                Đăng nhập
            </button>
        </form>

        <div class="auth-footer">
            Chưa có tài khoản?
            <a href="signup.php">Đăng ký</a>
        </div>

    </div>
</div>

</body>
</html>