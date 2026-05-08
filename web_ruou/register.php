<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $role = (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'admin' : 'customer';
    
    // Check if email exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $error = "Email này đã được sử dụng!";
    } else {
        $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')");
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký Tài Khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #fbf9f6; font-family: 'Montserrat', sans-serif; }
        h1, h4 { font-family: 'Playfair Display', serif; color: #5c0617; }
        .btn-primary { background-color: #d4af37; border-color: #d4af37; color: #1a1a1a; font-weight: 600; }
        .btn-primary:hover { background-color: #e5c158; border-color: #e5c158; }
        .btn-danger { border-radius: 30px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        .nav-tabs .nav-link { color: #555; padding: 10px 20px; font-weight: 500; transition: all 0.3s; }
        .nav-tabs .nav-link.active { font-weight: bold; color: #5c0617; border-bottom: 3px solid #5c0617; background: transparent; }
        .nav-tabs .nav-link:hover { border-color: transparent; color: #5c0617; }
        .form-control { border-radius: 8px; padding: 12px 15px; background-color: #fafafa; border: 1px solid #e0e0e0; }
        .form-control:focus { border-color: #d4af37; box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.2); background-color: #fff; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center mb-5"><a href="index.php" class="text-decoration-none" style="color: #d4af37; letter-spacing: 2px;">WINE SHOP</a></h1>
    <div class="row justify-content-center">
        <!-- Đăng ký -->
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-body p-5">
                    <h4 class="mb-4 text-center">Tạo Tài Khoản</h4>
                    
                    <ul class="nav nav-tabs mb-4 justify-content-center border-0" id="regTabs">
                        <li class="nav-item">
                            <a class="nav-link active border-0" data-bs-toggle="tab" href="#regCustomer">Khách Hàng</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger border-0" data-bs-toggle="tab" href="#regAdmin">Admin</a>
                        </li>
                    </ul>
                    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    
                    <div class="tab-content">
                        <!-- Khách hàng -->
                        <div class="tab-pane fade show active" id="regCustomer">
                            <form method="POST">
                                <input type="hidden" name="role" value="customer">
                                <div class="mb-3">
                                    <label class="form-label text-muted fw-bold small">Họ Tên</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted fw-bold small">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-bold small">Mật khẩu</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <button type="submit" name="register" class="btn btn-dark w-100 py-2 rounded-pill mb-3" style="background-color: #5c0617; border-color: #5c0617;">Đăng Ký Khách Hàng</button>
                            </form>
                        </div>
                        
                        <!-- Admin -->
                        <div class="tab-pane fade" id="regAdmin">
                            <form method="POST">
                                <input type="hidden" name="role" value="admin">
                                <div class="mb-3">
                                    <label class="form-label text-muted fw-bold small">Họ Tên Quản Trị</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted fw-bold small">Email Admin</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-muted fw-bold small">Mật khẩu</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <button type="submit" name="register" class="btn btn-danger w-100 py-2 rounded-pill mb-3">Đăng Ký Admin</button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted">Đã có tài khoản? <a href="login.php" class="text-decoration-none fw-bold" style="color: #d4af37;">Đăng nhập</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
