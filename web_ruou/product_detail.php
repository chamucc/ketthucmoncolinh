<?php
require 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $conn->query("SELECT * FROM products WHERE id = $id");
if ($res->num_rows == 0) {
    die("Sản phẩm không tồn tại.");
}
$product = $res->fetch_assoc();

// Xử lý gửi review
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);
    
    // Gửi review vào DB và cho hiển thị ngay lập tức (status = 'approved')
    $sql = "INSERT INTO reviews (user_id, product_id, rating, comment, status) VALUES ($user_id, $id, $rating, '$comment', 'approved')";
    if ($conn->query($sql)) {
        $msg = "Đánh giá của bạn đã được đăng thành công!";
    } else {
        $error = "Lỗi: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $product['name'] ?> - Chi Tiết Sản Phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .product-title { font-family: 'Playfair Display', serif; color: #5c0617; }
        .text-maroon { color: #5c0617; }
        .star-rating { color: #d4af37; font-size: 1.2rem; }
        .review-card { border-left: 4px solid #d4af37; border-radius: 8px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">WINE SHOP</a>
    <div class="d-flex ms-auto">
        <a href="cart.php" class="btn btn-light me-2">Giỏ hàng</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="profile.php" class="btn btn-outline-light me-2"><?=$_SESSION['user_name']?></a>
            <?php if($_SESSION['user_role'] == 'admin') echo '<a href="admin.php" class="btn btn-warning me-2">Admin</a>'; ?>
            <a href="login.php?action=logout" class="btn btn-danger">Thoát</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary">Đăng Nhập</a>
        <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container my-5">
    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    
    <div class="row">
        <!-- Ảnh Sản Phẩm -->
        <div class="col-md-5 mb-4">
            <img src="<?= $product['image'] ?>" class="img-fluid rounded shadow" alt="<?= $product['name'] ?>" onerror="this.src='https://placehold.co/500x500/maroon/white?text=Wine'">
        </div>
        
        <!-- Thông tin Sản Phẩm -->
        <div class="col-md-7">
            <h1 class="product-title display-5 fw-bold mb-3"><?= $product['name'] ?></h1>
            
            <div class="mb-4">
                <?php if ($product['sale_price']): ?>
                    <h2 class="text-danger fw-bold d-inline-block me-3"><?= format_vnd($product['sale_price']) ?></h2>
                    <h4 class="text-muted text-decoration-line-through d-inline-block"><?= format_vnd($product['price']) ?></h4>
                <?php else: ?>
                    <h2 class="text-danger fw-bold"><?= format_vnd($product['price']) ?></h2>
                <?php endif; ?>
            </div>

            <p class="lead mb-4"><?= nl2br(htmlspecialchars($product['description'] ?: 'Chưa có mô tả cho sản phẩm này.')) ?></p>
            
            <div class="d-flex gap-2 mb-5">
                <form action="cart.php" method="POST" class="d-flex gap-3 align-items-center">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="number" name="quantity" class="form-control text-center" value="1" min="1" style="width: 80px;">
                    <button type="submit" class="btn btn-dark btn-lg px-5">THÊM VÀO GIỎ HÀNG</button>
                </form>
            </div>
            
            <hr>
            <p class="text-muted small">Mã sản phẩm: WINE-<?= str_pad($product['id'], 4, '0', STR_PAD_LEFT) ?></p>
            <?php if($product['is_new']) echo '<span class="badge bg-success me-1">Sản phẩm mới</span>'; ?>
            <?php if($product['is_promo']) echo '<span class="badge bg-danger">Đang khuyến mãi</span>'; ?>
        </div>
    </div>

    <!-- Đánh Giá Khách Hàng -->
    <div class="row mt-5 pt-5 border-top">
        <div class="col-md-8 offset-md-2">
            <h3 class="product-title text-center mb-5">Đánh Giá Từ Khách Hàng</h3>
            
            <!-- Danh sách Đánh giá -->
            <div class="mb-5">
                <?php
                $rev_res = $conn->query("SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = $id AND r.status = 'approved' ORDER BY r.created_at DESC");
                if ($rev_res && $rev_res->num_rows > 0):
                    while ($rev = $rev_res->fetch_assoc()):
                ?>
                    <div class="card review-card mb-3 shadow-sm border-0 bg-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h6 class="fw-bold mb-1"><?= $rev['name'] ?></h6>
                                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($rev['created_at'])) ?></small>
                            </div>
                            <div class="star-rating mb-2">
                                <?= str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']) ?>
                            </div>
                            <p class="mb-0 text-secondary"><?= nl2br(htmlspecialchars($rev['comment'])) ?></p>
                        </div>
                    </div>
                <?php 
                    endwhile; 
                else: 
                ?>
                    <p class="text-center text-muted">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên đánh giá!</p>
                <?php endif; ?>
            </div>

            <!-- Form Đánh giá -->
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="mb-3 product-title">Viết đánh giá của bạn</h5>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Chất lượng sản phẩm:</label>
                                <select name="rating" class="form-select w-auto d-inline-block ms-2">
                                    <option value="5">5 Sao - Tuyệt vời</option>
                                    <option value="4">4 Sao - Rất tốt</option>
                                    <option value="3">3 Sao - Bình thường</option>
                                    <option value="2">2 Sao - Tệ</option>
                                    <option value="1">1 Sao - Rất tệ</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nhận xét của bạn:</label>
                                <textarea name="comment" class="form-control" rows="4" placeholder="Chia sẻ cảm nhận của bạn về hương vị, chất lượng..." required></textarea>
                            </div>
                            <button type="submit" name="submit_review" class="btn btn-dark">Gửi Đánh Giá</button>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <p class="mb-2">Bạn cần đăng nhập để có thể viết đánh giá.</p>
                            <a href="login.php" class="btn btn-outline-dark">Đăng nhập ngay</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
