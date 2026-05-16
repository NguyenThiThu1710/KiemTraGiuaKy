<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];

$stmt = $conn->prepare("INSERT INTO products(user_id, name, description, price, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
$stmt->bind_param("issd", $user_id, $name, $description, $price);
$stmt->execute();

header("Location: ../product.php");
exit;
?>