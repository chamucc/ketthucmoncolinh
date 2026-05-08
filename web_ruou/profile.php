<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $conn->query("UPDATE users SET name='$name', phone='$phone', address='$address' WHERE id=$user_id");
    $_SESSION['user_name'] = $name;
    $msg = "Cập nhật thông tin thành công!";
}

$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hồ Sơ Của Tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="index.php" class="navbar-brand">WINE SHOP</a>
        <a href="index.php" class="btn btn-outline-light">Quay lại Trang chủ</a>
    </div>
</nav>

<div class="container mt-5">
    <h2>Hồ Sơ Của Tôi</h2>
    <hr>
    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4>Thông tin cá nhân</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Họ Tên</label>
                            <input type="text" name="name" value="<?=$user['name']?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" value="<?=$user['email']?>" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Số điện thoại</label>
                            <input type="text" name="phone" value="<?=$user['phone']?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Địa chỉ giao hàng</label>
                            <textarea name="address" class="form-control"><?=$user['address']?></textarea>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">Lưu Thay Đổi</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4>Lịch sử đơn hàng</h4>
                    <table class="table table-bordered">
                        <thead><tr><th>Mã ĐH</th><th>Tổng Tiền</th><th>Ngày Đặt</th><th>Trạng Thái</th></tr></thead>
                        <tbody>
                        <?php 
                        $res = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC");
                        while($r = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td>#<?=$r['id']?></td>
                            <td><?=format_vnd($r['total'])?></td>
                            <td><?=$r['created_at']?></td>
                            <td><span class="badge bg-<?php echo $r['status']=='mới'?'primary':($r['status']=='đã giao'?'success':($r['status']=='đã hủy'?'danger':'warning')); ?>"><?=$r['status']?></span></td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
