<?php
$conn = new mysqli("localhost", "root", "", "db_products");

if ($conn->connect_error) {
    die("Kết nối database thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>