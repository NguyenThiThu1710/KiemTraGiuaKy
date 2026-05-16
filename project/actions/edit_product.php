<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    UPDATE products 
    SET name = ?, description = ?, price = ?, updated_at = NOW() 
    WHERE id = ? AND user_id = ?
");

$stmt->bind_param("ssdii", $name, $description, $price, $id, $user_id);
$stmt->execute();

header("Location: ../product.php");
exit;
?>