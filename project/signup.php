<?php
include "includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $birthday = $_POST['birthday'];
    $address = trim($_POST['address']);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows > 0) {

        $message = "Email đã tồn tại!";

    } else {

        $stmt = $conn->prepare("
            INSERT INTO users(
                fullname,
                email,
                password,
                birthday,
                address
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssss",
            $fullname,
            $email,
            $password,
            $birthday,
            $address
        );

        if ($stmt->execute()) {

            header("Location: login.php");
            exit;

        } else {

            $message = "Đăng ký thất bại!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="includes/style.css">
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-card">

        <h2>Đăng ký tài khoản</h2>

        <p class="auth-sub">
            Tạo tài khoản để quản lý sản phẩm
        </p>

        <?php if (!empty($message)): ?>

            <div class="error">
                <?= $message ?>
            </div>

        <?php endif; ?>

        <form method="post">

            <div class="form-group">
                <label>Họ tên</label>

                <input 
                    type="text" 
                    name="fullname" 
                    placeholder="Nhập họ tên"
                    required
                >
            </div>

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

            <div class="form-group">
                <label>Ngày sinh</label>

                <input 
                    type="date" 
                    name="birthday"
                    required
                >
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>

                <input 
                    type="text" 
                    name="address" 
                    placeholder="Nhập địa chỉ"
                    required
                >
            </div>

            <button type="submit" class="auth-btn">
                Đăng ký
            </button>

        </form>

        <div class="auth-footer">
            Đã có tài khoản?
            <a href="login.php">Đăng nhập</a>
        </div>

    </div>

</div>

</body>
</html>