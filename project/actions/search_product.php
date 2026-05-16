<?php
$keyword = $_GET['keyword'] ?? "";
$sort = $_GET['sort'] ?? "created_at_desc";

header("Location: ../product.php?keyword=" . urlencode($keyword) . "&sort=" . urlencode($sort));
exit;
?>