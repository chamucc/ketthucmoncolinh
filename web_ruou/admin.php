<?php
require 'config.php';

// Kiểm tra quyền
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// Cập nhật trạng thái đơn hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_order'])) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");

    // Giả lập gửi mail
    $u_res = $conn->query("SELECT u.name FROM users u JOIN orders o ON u.id = o.user_id WHERE o.id = $order_id");
    $uname = $u_res->fetch_assoc()['name'];
    file_put_contents("email_log.txt", "To: $uname | Message: Đơn hàng #$order_id của bạn đã được cập nhật thành: $status\n", FILE_APPEND);

    $msg = "Cập nhật trạng thái đơn hàng thành công!";
}

// Thêm sản phẩm
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : 'NULL';
    $description = $conn->real_escape_string($_POST['description']);
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_promo = isset($_POST['is_promo']) ? 1 : 0;
    $is_recommended = isset($_POST['is_recommended']) ? 1 : 0;

    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        if (!is_dir('uploads'))
            mkdir('uploads');
        $image = 'uploads/' . time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    } else {
        $image = $conn->real_escape_string($_POST['image_url']);
    }

    $sql = "INSERT INTO products (category_id, name, price, sale_price, image, description, is_new, is_promo, is_recommended) 
            VALUES ($category_id, '$name', $price, $sale_price, '$image', '$description', $is_new, $is_promo, $is_recommended)";
    if ($conn->query($sql)) {
        $msg = "Thêm sản phẩm thành công!";
    } else {
        $msg = "Lỗi: " . $conn->error;
    }
}

// Cập nhật sản phẩm
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_product'])) {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : 'NULL';
    $description = $conn->real_escape_string($_POST['description']);
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_promo = isset($_POST['is_promo']) ? 1 : 0;
    $is_recommended = isset($_POST['is_recommended']) ? 1 : 0;

    $image_sql = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        if (!is_dir('uploads'))
            mkdir('uploads');
        $image = 'uploads/' . time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
        $image_sql = ", image='$image'";
    } elseif (!empty($_POST['image_url'])) {
        $image = $conn->real_escape_string($_POST['image_url']);
        $image_sql = ", image='$image'";
    }

    $sql = "UPDATE products SET category_id=$category_id, name='$name', price=$price, sale_price=$sale_price $image_sql, description='$description', is_new=$is_new, is_promo=$is_promo, is_recommended=$is_recommended WHERE id=$id";
    if ($conn->query($sql)) {
        $msg = "Cập nhật sản phẩm thành công!";
    } else {
        $msg = "Lỗi: " . $conn->error;
    }
}

// Xóa sản phẩm
if (isset($_GET['delete_product'])) {
    $id = intval($_GET['delete_product']);
    if ($conn->query("DELETE FROM products WHERE id=$id")) {
        $msg = "Đã xóa sản phẩm!";
    } else {
        $msg = "Không thể xóa vì sản phẩm này đã được mua hoặc được đánh giá!";
    }
}

// Xóa user
if (isset($_GET['delete_user'])) {
    $id = intval($_GET['delete_user']);
    $conn->query("DELETE FROM users WHERE id=$id");
}

// Cập nhật Liên hệ (Chăm sóc khách hàng)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_contact'])) {
    $contact_id = intval($_POST['contact_id']);
    if (isset($_POST['mark_contacted'])) {
        $conn->query("UPDATE contacts SET status='đã liên hệ' WHERE id=$contact_id");
        $msg = "Đã đánh dấu là đã liên hệ!";
    } elseif (isset($_POST['delete_contact'])) {
        $conn->query("DELETE FROM contacts WHERE id=$contact_id");
        $msg = "Đã xóa tin nhắn liên hệ!";
    }
}

// Cập nhật Đánh giá
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_review'])) {
    $rev_id = intval($_POST['review_id']);
    if (isset($_POST['approve'])) {
        $conn->query("UPDATE reviews SET status='approved' WHERE id=$rev_id");
        $msg = "Đã duyệt đánh giá thành công!";
    } elseif (isset($_POST['delete'])) {
        $conn->query("DELETE FROM reviews WHERE id=$rev_id");
        $msg = "Đã xóa đánh giá!";
    }
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #fbf9f6;
            /* Soft warm off-white */
            color: #333;
            /* Subtle dot pattern background */
            background-image: radial-gradient(rgba(92, 6, 23, 0.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .brand-logo {
            font-family: 'Playfair Display', serif;
            color: #5c0617;
            /* Deep Burgundy */
        }

        /* Sidebar Styling */
        .bg-dark {
            background: linear-gradient(180deg, #1a1a1a 0%, #2c0e14 100%) !important;
            box-shadow: 5px 0 25px rgba(0, 0, 0, 0.15);
            border-right: 1px solid rgba(212, 175, 55, 0.2);
            position: relative;
            z-index: 10;
        }

        .bg-dark h4 {
            color: #d4af37 !important;
            /* Gold */
            text-align: center;
            font-size: 1.5rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
            margin-bottom: 30px !important;
        }

        .nav-link {
            color: #e0e0e0 !important;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            border-radius: 8px;
            margin-bottom: 8px;
            padding: 12px 20px;
            font-weight: 400;
            letter-spacing: 0.5px;
        }

        .nav-link:hover {
            color: #fff !important;
            background: rgba(212, 175, 55, 0.15);
            transform: translateX(8px);
            box-shadow: inset 3px 0 0 #d4af37;
        }

        .nav-link.text-warning {
            color: #d4af37 !important;
            font-weight: 500;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 0;
        }

        .nav-link.text-warning:hover {
            background: transparent;
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
            box-shadow: none;
        }

        /* Content Area */
        .p-4.w-100 {
            padding: 2.5rem !important;
        }

        h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: #d4af37;
        }

        /* Cards & Tables */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: #5c0617;
            padding: 1.5rem;
        }

        .table-bordered {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            background: white;
        }

        .table th {
            background-color: #5c0617;
            color: #f1dfa8;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            padding: 18px 15px;
            border: none;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            border-color: #f0f0f0;
            color: #444;
        }

        .table tr:hover td {
            background-color: #fff9f9;
        }

        /* Images */
        .table img {
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            border: 2px solid white;
            transition: transform 0.3s;
        }

        .table img:hover {
            transform: scale(1.1);
        }

        /* Buttons & Forms */
        .btn {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 0.8rem;
        }

        .btn-primary {
            background-color: #5c0617;
            border-color: #5c0617;
        }

        .btn-primary:hover {
            background-color: #7a0b22;
            border-color: #7a0b22;
            box-shadow: 0 5px 15px rgba(92, 6, 23, 0.3);
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: #d4af37;
            border-color: #d4af37;
            color: #1a1a1a;
            box-shadow: 0 4px 10px rgba(212, 175, 55, 0.3);
        }

        .btn-success:hover {
            background-color: #e5c158;
            border-color: #e5c158;
            color: #1a1a1a;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
            transform: translateY(-2px);
        }

        .btn-info {
            background-color: #f1dfa8;
            border-color: #f1dfa8;
            color: #5c0617;
        }

        .btn-info:hover {
            background-color: #e5c158;
            border-color: #e5c158;
            color: #5c0617;
            transform: translateY(-2px);
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            background-color: #fafafa;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #d4af37;
            background-color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.2);
        }

        .form-label {
            font-weight: 500;
            color: #5c0617;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">
            <h4 class="mb-4">ADMIN PANEL</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="admin.php?page=orders" class="nav-link text-white">Quản lý Đơn hàng</a>
                </li>
                <li class="nav-item"><a href="admin.php?page=users" class="nav-link text-white">Quản lý User</a></li>
                <li class="nav-item"><a href="admin.php?page=products" class="nav-link text-white">Quản lý Sản phẩm</a>
                </li>
                <li class="nav-item"><a href="admin.php?page=reviews" class="nav-link text-white">Quản lý Đánh giá</a>
                </li>
                <li class="nav-item"><a href="admin.php?page=contacts" class="nav-link text-white">Chăm sóc Khách
                        hàng</a>
                </li>
                <li class="nav-item mt-5"><a href="index.php" class="nav-link text-warning">Về Trang Chủ</a></li>
            </ul>
        </div>

        <div class="p-4 w-100">
            <?php if (isset($msg))
                echo "<div class='alert alert-success'>$msg</div>"; ?>

            <?php $page = $_GET['page'] ?? 'orders';
            if ($page == 'orders'): ?>
                <h2>Quản lý Đơn hàng</h2>
                <table class="table table-bordered mt-3">
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                    <?php
                    $res = $conn->query("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status NOT IN ('đã giao', 'đã hủy') ORDER BY created_at DESC");
                    while ($r = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= $r['name'] ?></td>
                            <td><?= format_vnd($r['total']) ?></td>
                            <td><?= $r['created_at'] ?></td>
                            <td>
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="order_id" value="<?= $r['id'] ?>">
                                    <select name="status" class="form-select form-select-sm me-2">
                                        <option value="mới" <?= $r['status'] == 'mới' ? 'selected' : '' ?>>Mới</option>
                                        <option value="đang giao" <?= $r['status'] == 'đang giao' ? 'selected' : '' ?>>Đang giao
                                        </option>
                                        <option value="đã giao" <?= $r['status'] == 'đã giao' ? 'selected' : '' ?>>Đã giao</option>
                                        <option value="đã hủy" <?= $r['status'] == 'đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
                                    </select>
                                    <button type="submit" name="update_order" class="btn btn-sm btn-primary">Lưu</button>
                                </form>
                            </td>
                            <td><a href="admin.php?page=order_details&id=<?= $r['id'] ?>" class="btn btn-sm btn-info">Chi
                                    tiết</a></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php endif; ?>

            <?php if ($page == 'order_details' && isset($_GET['id'])):
                $order_id = intval($_GET['id']);
                $o_res = $conn->query("SELECT o.*, u.name, u.phone, u.address, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = $order_id");
                $order = $o_res->fetch_assoc();
                ?>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Chi tiết Đơn hàng #<?= $order_id ?></h2>
                    <a href="admin.php?page=orders" class="btn btn-secondary">Quay lại</a>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-light"><strong>Thông tin Khách hàng</strong></div>
                    <div class="card-body">
                        <p><strong>Họ tên:</strong> <?= $order['name'] ?></p>
                        <p><strong>Email:</strong> <?= $order['email'] ?></p>
                        <p><strong>Điện thoại:</strong> <?= $order['phone'] ?: 'Chưa cung cấp' ?></p>
                        <p><strong>Địa chỉ:</strong> <?= $order['address'] ?: 'Chưa cung cấp' ?></p>
                        <p><strong>Trạng thái hiện tại:</strong> <span
                                class="badge bg-primary"><?= mb_strtoupper($order['status']) ?></span></p>
                    </div>
                </div>

                <h4>Danh sách Sản phẩm</h4>
                <table class="table table-bordered mt-2">
                    <thead class="table-light">
                        <tr>
                            <th>Ảnh</th>
                            <th>Tên Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $det_res = $conn->query("SELECT d.*, p.name, p.image FROM order_details d JOIN products p ON d.product_id = p.id WHERE d.order_id = $order_id");
                        $total = 0;
                        if ($det_res && $det_res->num_rows > 0):
                            while ($d = $det_res->fetch_assoc()):
                                $sub = $d['price'] * $d['quantity'];
                                $total += $sub;
                                ?>
                                <tr>
                                    <td><img src="<?= $d['image'] ?>" width="50" alt="img"
                                            onerror="this.src='https://placehold.co/50x50/maroon/white?text=Wine'"></td>
                                    <td><?= $d['name'] ?></td>
                                    <td><?= format_vnd($d['price']) ?></td>
                                    <td><?= $d['quantity'] ?></td>
                                    <td><?= format_vnd($sub) ?></td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Không tìm thấy chi tiết sản phẩm.</td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td class="text-danger fw-bold"><?= format_vnd($total) ?></td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php if ($page == 'users'): ?>
                <h2>Quản lý Người dùng</h2>
                <table class="table table-bordered mt-3">
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Quyền</th>
                        <th>Thao tác</th>
                    </tr>
                    <?php
                    $res = $conn->query("SELECT * FROM users");
                    while ($r = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= $r['name'] ?></td>
                            <td><?= $r['email'] ?></td>
                            <td><?= $r['role'] ?></td>
                            <td>
                                <a href="admin.php?delete_user=<?= $r['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Xóa?')">Xóa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php endif; ?>

            <?php if ($page == 'contacts'): ?>
                <h2>Chăm sóc Khách hàng</h2>
                <table class="table table-bordered mt-3">
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Nội dung tin nhắn</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                    <?php
                    $res = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
                    if ($res && $res->num_rows > 0):
                        while ($r = $res->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['email']) ?></td>
                                <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
                                <td><span
                                        class="badge <?= $r['status'] == 'đã liên hệ' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $r['status'] ?></span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="contact_id" value="<?= $r['id'] ?>">
                                        <?php if ($r['status'] == 'chưa liên hệ'): ?>
                                            <button type="submit" name="mark_contacted" class="btn btn-sm btn-success mb-1">Đã liên
                                                hệ</button>
                                        <?php endif; ?>
                                        <button type="submit" name="delete_contact" class="btn btn-sm btn-danger mb-1"
                                            onclick="return confirm('Xóa tin nhắn này?')">Xóa</button>
                                        <input type="hidden" name="update_contact" value="1">
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Chưa có tin nhắn nào.</td>
                        </tr>
                    <?php endif; ?>
                </table>
            <?php endif; ?>

            <?php if ($page == 'reviews'): ?>
                <h2>Quản lý Đánh giá</h2>
                <table class="table table-bordered mt-3">
                    <tr>
                        <th>ID</th>
                        <th>Sản phẩm</th>
                        <th>Khách hàng</th>
                        <th>Đánh giá</th>
                        <th>Nội dung</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                    <?php
                    $res = $conn->query("SELECT r.*, p.name as pname, u.name as uname FROM reviews r JOIN products p ON r.product_id = p.id JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC");
                    while ($r = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= $r['pname'] ?></td>
                            <td><?= $r['uname'] ?></td>
                            <td class="text-warning fs-5"><?= str_repeat('★', $r['rating']) ?></td>
                            <td><?= htmlspecialchars($r['comment']) ?></td>
                            <td><span
                                    class="badge <?= $r['status'] == 'approved' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $r['status'] == 'approved' ? 'Đã duyệt' : 'Chờ duyệt' ?></span>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="review_id" value="<?= $r['id'] ?>">
                                    <?php if ($r['status'] == 'pending'): ?>
                                        <button type="submit" name="approve" class="btn btn-sm btn-success mb-1">Duyệt</button>
                                    <?php endif; ?>
                                    <button type="submit" name="delete" class="btn btn-sm btn-danger mb-1"
                                        onclick="return confirm('Xóa đánh giá này?')">Xóa</button>
                                    <input type="hidden" name="update_review" value="1">
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php endif; ?>

            <?php if ($page == 'products'): ?>
                <h2>Quản lý Sản phẩm</h2>
                <a href="admin.php?page=add_product" class="btn btn-success mb-3">Thêm Sản phẩm</a>
                <table class="table table-bordered">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên</th>
                        <th>Giá</th>
                        <th>Thao tác</th>
                    </tr>
                    <?php
                    $res = $conn->query("SELECT * FROM products");
                    while ($r = $res->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><img src="<?= $r['image'] ?>" width="50"
                                    onerror="this.src='https://placehold.co/50x50/maroon/white?text=Wine'"></td>
                            <td><?= $r['name'] ?></td>
                            <td><?= format_vnd($r['price']) ?></td>
                            <td>
                                <a href="admin.php?page=edit_product&id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="admin.php?delete_product=<?= $r['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php endif; ?>

            <?php if ($page == 'add_product'): ?>
                <h2>Thêm Sản phẩm Mới</h2>
                <form method="POST" enctype="multipart/form-data" class="mt-4" style="max-width: 800px;">
                    <div class="mb-3">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Chọn danh mục...</option>
                            <?php
                            $c_res = $conn->query("SELECT * FROM categories");
                            while ($c = $c_res->fetch_assoc())
                                echo "<option value='{$c['id']}'>{$c['name']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá bán (VNĐ)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Giá khuyến mãi (nếu có)</label>
                            <input type="number" name="sale_price" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ảnh sản phẩm (Tải lên)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hoặc nhập URL ảnh</label>
                            <input type="text" name="image_url" class="form-control" placeholder="https://...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả chi tiết</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="mb-4">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="is_new" id="is_new" value="1">
                            <label class="form-check-label" for="is_new">Sản phẩm mới</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="is_promo" id="is_promo" value="1">
                            <label class="form-check-label" for="is_promo">Đang khuyến mãi</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="is_recommended" id="is_recommended"
                                value="1">
                            <label class="form-check-label" for="is_recommended">Gợi ý</label>
                        </div>
                    </div>
                    <button type="submit" name="add_product" class="btn btn-primary">Thêm Sản phẩm</button>
                    <a href="admin.php?page=products" class="btn btn-secondary">Hủy</a>
                </form>
            <?php endif; ?>

            <?php if ($page == 'edit_product' && isset($_GET['id'])):
                $id = intval($_GET['id']);
                $p_res = $conn->query("SELECT * FROM products WHERE id=$id");
                if ($p = $p_res->fetch_assoc()):
                    ?>
                    <h2>Sửa Sản phẩm</h2>
                    <form method="POST" enctype="multipart/form-data" class="mt-4" style="max-width: 800px;">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label">Tên sản phẩm</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($p['name']) ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Danh mục</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Chọn danh mục...</option>
                                <?php
                                $c_res = $conn->query("SELECT * FROM categories");
                                while ($c = $c_res->fetch_assoc()) {
                                    $sel = $c['id'] == $p['category_id'] ? 'selected' : '';
                                    echo "<option value='{$c['id']}' $sel>{$c['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Giá bán (VNĐ)</label>
                                <input type="number" name="price" class="form-control" value="<?= $p['price'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Giá khuyến mãi (nếu có)</label>
                                <input type="number" name="sale_price" class="form-control" value="<?= $p['sale_price'] ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ảnh sản phẩm (Tải lên thay thế)</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <div class="mt-2"><img src="<?= $p['image'] ?>" height="60" alt="Current Image"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Hoặc nhập URL ảnh thay thế</label>
                                <input type="text" name="image_url" class="form-control" placeholder="Để trống nếu không đổi">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả chi tiết</label>
                            <textarea name="description" class="form-control"
                                rows="4"><?= htmlspecialchars($p['description']) ?></textarea>
                        </div>
                        <div class="mb-4">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_new" id="edit_is_new" value="1"
                                    <?= $p['is_new'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="edit_is_new">Sản phẩm mới</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_promo" id="edit_is_promo" value="1"
                                    <?= $p['is_promo'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="edit_is_promo">Đang khuyến mãi</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_recommended" id="edit_is_recommended"
                                    value="1" <?= $p['is_recommended'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="edit_is_recommended">Gợi ý</label>
                            </div>
                        </div>
                        <button type="submit" name="edit_product" class="btn btn-warning">Lưu thay đổi</button>
                        <a href="admin.php?page=products" class="btn btn-secondary">Hủy</a>
                    </form>
                <?php endif; endif; ?>
        </div>
    </div>

    <!-- Hiệu ứng lá vàng rơi sang trọng -->
    <style>
        .gold-leaf {
            position: fixed;
            top: -50px;
            width: 25px;
            height: 25px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23d4af37"><path d="M17,8C8,10 5.9,16.17 3.82,21.34L5.71,22L6.66,19.7C7.14,19.87 7.64,20 8,20C19,20 22,3 22,3C21,5 14,5.25 9,6.25C4,7.25 7,11.5 7,11.5C7,11.5 12,8 17,8Z"/></svg>') no-repeat center center;
            background-size: contain;
            animation: leaf-fall linear forwards;
            z-index: 9999;
            pointer-events: none;
            filter: drop-shadow(0px 2px 2px rgba(0, 0, 0, 0.2));
        }

        @keyframes leaf-fall {
            to {
                transform: translateY(105vh) rotate(720deg);
            }
        }
    </style>
    <script>
        function createLeaf() {
            const leaf = document.createElement('div');
            leaf.className = 'gold-leaf';
            leaf.style.left = Math.random() * 100 + 'vw';
            leaf.style.animationDuration = Math.random() * 5 + 4 + 's'; // 4-9 giây để rơi từ từ
            leaf.style.opacity = Math.random() * 0.5 + 0.3;
            // Xoay lá theo các hướng ngẫu nhiên lúc bắt đầu
            leaf.style.transform = 'rotate(' + (Math.random() * 360) + 'deg)';
            document.body.appendChild(leaf);
            setTimeout(() => { leaf.remove(); }, 9000);
        }
        // Tạo lá rơi liên tục
        setInterval(createLeaf, 600);
    </script>
</body>

</html>