<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];

$keyword = $_GET['keyword'] ?? "";
$sort = $_GET['sort'] ?? "created_at_asc";
$page = $_GET['page'] ?? 1;

$limit = 5;
$offset = ($page - 1) * $limit;

$sortOptions = [
    "created_at_desc" => "created_at DESC, id DESC",
    "created_at_asc"  => "created_at ASC, id ASC",
    "price_desc"      => "price DESC, created_at DESC, id DESC",
    "price_asc"       => "price ASC, created_at DESC, id DESC"
];

if (!array_key_exists($sort, $sortOptions)) {
    $sort = "created_at_desc";
}

$orderBy = $sortOptions[$sort];
$searchKeyword = "%$keyword%";

$countSql = "SELECT COUNT(*) AS total FROM products WHERE user_id = ? AND name LIKE ?";
$stmtCount = $conn->prepare($countSql);
$stmtCount->bind_param("is", $user_id, $searchKeyword);
$stmtCount->execute();
$totalResult = $stmtCount->get_result()->fetch_assoc();
$totalPages = ceil($totalResult['total'] / $limit);

$sql = "SELECT * FROM products 
        WHERE user_id = ? AND name LIKE ? 
        ORDER BY $orderBy
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isii", $user_id, $searchKeyword, $limit, $offset);
$stmt->execute();
$products = $stmt->get_result();

include "includes/header.php";
?>

<div class="header">
    <div class="header-left">
        <div>
            <h2>Quản lý sản phẩm</h2>
            <p>Xin chào, <?= htmlspecialchars($fullname) ?> 👋</p>
        </div>
    </div>

    <div class="account-dropdown">
        <button type="button" class="account-btn" onclick="toggleAccountMenu()">
            <?= htmlspecialchars($fullname) ?> ▾
        </button>

        <div class="account-menu" id="accountMenu">
            <a href="logout.php">Đăng xuất</a>
        </div>
    </div>
</div>

<div class="search-section">
    <form method="get" action="actions/search_product.php" class="search-box">
        <input 
            type="text" 
            name="keyword" 
            placeholder="Tìm sản phẩm theo tên..." 
            value="<?= htmlspecialchars($keyword) ?>"
        >

        <button type="submit">🔍 Tìm kiếm</button>

        <select name="sort" onchange="this.form.submit()">
            <option value="created_at_desc" <?= $sort == 'created_at_desc' ? 'selected' : '' ?>>Ngày tạo mới nhất</option>
            <option value="created_at_asc" <?= $sort == 'created_at_asc' ? 'selected' : '' ?>>Ngày tạo cũ nhất</option>
            <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
            <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
        </select>
    </form>
</div>

<div class="grid">

    <div class="card">
        <h3>＋ Thêm sản phẩm mới</h3>
        <p class="card-sub">Điền thông tin để thêm sản phẩm</p>

        <form method="post" action="actions/add_product.php">
            <div class="form-group">
                <label>Tên sản phẩm <span style="color:red">*</span></label>
                <input type="text" name="name" placeholder="Nhập tên sản phẩm" required>
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" placeholder="Nhập mô tả sản phẩm"></textarea>
            </div>

            <div class="form-group">
                <label>Giá (VNĐ) <span style="color:red">*</span></label>
                <input type="number" name="price" placeholder="Nhập giá sản phẩm" required>
            </div>

            <button type="submit">＋ Thêm sản phẩm</button>
        </form>
    </div>

    <div class="card">
        <h3>☷ Danh sách sản phẩm</h3>
        <p class="card-sub">Quản lý, chỉnh sửa hoặc xóa sản phẩm</p>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>STT</th>
                    <th>Tên sản phẩm</th>
                    <th>Mô tả</th>
                    <th>Giá</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>

                <?php $stt = $offset + 1; ?>
                <?php while ($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?= $stt++ ?></td>
                        <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td class="price"><?= number_format($row['price']) ?> VNĐ</td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <div class="actions">
                                <button 
                                    type="button" 
                                    class="edit-btn"
                                    onclick="openEditModal(
                                        '<?= $row['id'] ?>',
                                        '<?= htmlspecialchars($row['name'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($row['description'], ENT_QUOTES) ?>',
                                        '<?= $row['price'] ?>'
                                    )"
                                >
                                    Sửa
                                </button>

                                <a 
                                    class="delete-btn"
                                    href="actions/delete_product.php?id=<?= $row['id'] ?>" 
                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')"
                                >
                                    Xóa
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a 
                    class="<?= $i == $page ? 'active' : '' ?>" 
                    href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>&sort=<?= $sort ?>"
                >
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>

</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <h3>Sửa sản phẩm</h3>
        <p class="card-sub">Cập nhật thông tin sản phẩm</p>

        <form method="post" action="actions/edit_product.php">
            <input type="hidden" name="id" id="edit_id">

            <div class="form-group">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" id="edit_name" required>
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" id="edit_description"></textarea>
            </div>

            <div class="form-group">
                <label>Giá</label>
                <input type="number" name="price" id="edit_price" required>
            </div>

            <div class="modal-actions">
                <button type="submit">Lưu thay đổi</button>
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Hủy</button>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>