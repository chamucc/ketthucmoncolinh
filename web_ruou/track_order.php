<?php
require 'config.php';

$order = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['track'])) {
    $order_id = intval($_POST['order_id']);
    // Cho phép tìm bằng email hoặc sđt
    $contact = $conn->real_escape_string($_POST['contact']);

    $sql = "SELECT o.*, u.name, u.email, u.phone, u.address 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.id = $order_id AND (u.email = '$contact' OR u.phone = '$contact')";
    
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        $order = $res->fetch_assoc();
    } else {
        $error = "Không tìm thấy đơn hàng hoặc thông tin liên lạc không khớp!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch Sử Đơn Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #fbf9f6; font-family: 'Montserrat', sans-serif; }
        .bg-dark { background: rgba(26, 26, 26, 0.95) !important; }
        h2, h4, .brand-logo { font-family: 'Playfair Display', serif; color: #5c0617; }
        .track-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-primary { background-color: #d4af37; border-color: #d4af37; color: #1a1a1a; font-weight: 600; }
        .btn-primary:hover { background-color: #e5c158; border-color: #e5c158; color: #1a1a1a; }
        .status-badge { font-size: 1.1rem; padding: 8px 15px; border-radius: 30px; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand brand-logo" style="color: #d4af37 !important; font-size: 1.8rem; letter-spacing: 2px;">WINE SHOP</a>
        <a href="index.php" class="btn btn-outline-light">Quay lại Trang chủ</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-center mb-4">Lịch Sử Đơn Hàng</h2>
            
            <div class="card track-card mb-4">
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label class="form-label">Mã Đơn Hàng (ID)</label>
                                <input type="number" name="order_id" class="form-control" required placeholder="Ví dụ: 10">
                            </div>
                            <div class="col-md-5 mb-3">
                                <label class="form-label">Email hoặc Số điện thoại</label>
                                <input type="text" name="contact" class="form-control" required placeholder="Thông tin lúc đặt hàng">
                            </div>
                            <div class="col-md-2 mb-3 d-flex align-items-end">
                                <button type="submit" name="track" class="btn btn-primary w-100">Xem Lịch Sử</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger text-center"><?= $error ?></div>
            <?php endif; ?>

            <?php if($order): ?>
                <div class="card track-card">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <h4 class="mb-0">Chi Tiết Đơn Hàng #<?= $order['id'] ?></h4>
                            <?php 
                                $bg = 'primary';
                                if($order['status'] == 'đang giao') $bg = 'info text-dark';
                                if($order['status'] == 'đã giao') $bg = 'success';
                                if($order['status'] == 'đã hủy') $bg = 'danger';
                            ?>
                            <span class="badge bg-<?= $bg ?> status-badge text-uppercase"><?= $order['status'] ?></span>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p class="text-muted mb-1">Ngày đặt hàng</p>
                                <h6><?= $order['created_at'] ?></h6>
                                <p class="text-muted mb-1 mt-3">Người nhận</p>
                                <h6><?= $order['name'] ?> (<?= $order['phone'] ?>)</h6>
                                <h6><?= $order['address'] ?></h6>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="text-muted mb-1">Tổng tiền thanh toán</p>
                                <h5 class="text-danger fw-bold"><?= format_vnd($order['total']) ?></h5>
                            </div>
                        </div>
                        
                        <h5 class="mb-3">Sản phẩm đã mua</h5>
                        <table class="table table-borderless">
                            <tbody>
                            <?php 
                            $det_res = $conn->query("SELECT d.*, p.name, p.image FROM order_details d JOIN products p ON d.product_id = p.id WHERE d.order_id = " . $order['id']);
                            while($d = $det_res->fetch_assoc()):
                            ?>
                                <tr class="border-bottom">
                                    <td width="60"><img src="<?= $d['image'] ?>" class="rounded" width="50" height="50" style="object-fit:cover" onerror="this.src='https://placehold.co/50x50/maroon/white?text=Wine'"></td>
                                    <td class="align-middle">
                                        <h6 class="mb-0"><?= $d['name'] ?></h6>
                                        <small class="text-muted">SL: <?= $d['quantity'] ?></small>
                                    </td>
                                    <td class="align-middle text-end fw-bold"><?= format_vnd($d['price'] * $d['quantity']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>
