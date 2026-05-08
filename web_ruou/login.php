<?php
require 'config.php';

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // Trong thực tế nên dùng password_hash
    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        header("Location: " . ($user['role'] == 'admin' ? "admin.php" : "index.php"));
        exit;
    } else {
        $error = "Sai email hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập Tài Khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #fbf9f6; font-family: 'Montserrat', sans-serif; }
        h1, h4 { font-family: 'Playfair Display', serif; color: #5c0617; }
        .btn-primary { background-color: #d4af37; border-color: #d4af37; color: #1a1a1a; font-weight: 600; }
        .btn-primary:hover { background-color: #e5c158; border-color: #e5c158; color: #1a1a1a; }
        .card { border-radius: 15px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        .form-control { border-radius: 8px; padding: 12px 15px; background-color: #fafafa; border: 1px solid #e0e0e0; }
        .form-control:focus { border-color: #d4af37; box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.2); background-color: #fff; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center mb-5"><a href="index.php" class="text-decoration-none" style="color: #d4af37; letter-spacing: 2px;">WINE SHOP</a></h1>
    <div class="row justify-content-center">
        <!-- Đăng nhập -->
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-body p-5">
                    <h4 class="mb-4 text-center">Đăng Nhập</h4>
                    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <?php if(isset($_GET['registered'])) echo "<div class='alert alert-success'>Đăng ký thành công! Vui lòng đăng nhập.</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-bold small">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-bold small">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 py-2 rounded-pill mb-3">Đăng Nhập</button>
                    </form>
                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted">Chưa có tài khoản? <a href="register.php" class="text-decoration-none fw-bold" style="color: #5c0617;">Đăng ký ngay</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
