<?php
require 'config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý giỏ hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $product_id = intval($_POST['product_id']);

    if ($action == 'add') {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        header("Location: cart.php");
        exit;
    } elseif ($action == 'update') {
        $qty = intval($_POST['quantity']);
        if ($qty > 0) $_SESSION['cart'][$product_id] = $qty;
        else unset($_SESSION['cart'][$product_id]);
        header("Location: cart.php");
        exit;
    } elseif ($action == 'remove') {
        unset($_SESSION['cart'][$product_id]);
        header("Location: cart.php");
        exit;
    }
}

// Xử lý Thanh Toán
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
    if (!empty($_SESSION['cart'])) {
        $user_id = $_SESSION['user_id'];
        $total = $_POST['total'];
        
        $conn->query("INSERT INTO orders (user_id, total, status) VALUES ($user_id, $total, 'mới')");
        $order_id = $conn->insert_id;

        foreach ($_SESSION['cart'] as $id => $qty) {
            $price = $_POST['price_'.$id];
            $conn->query("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES ($order_id, $id, $qty, $price)");
        }
        
        // Gửi email giả lập (tạo file txt do không có server mail thật)
        $msg = "Cảm ơn bạn đã đặt hàng. Mã đơn hàng: $order_id, Tổng tiền: ".format_vnd($total);
        file_put_contents("email_log.txt", "To: ".$_SESSION['user_name']." | Message: $msg\n", FILE_APPEND);

        $_SESSION['cart'] = [];
        $success = "Đặt hàng thành công! Vui lòng kiểm tra email.";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2><a href="index.php" class="text-decoration-none text-dark">WINE SHOP</a> - Giỏ Hàng</h2>
    <hr>
    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if(empty($_SESSION['cart'])): ?>
                        <p>Giỏ hàng trống. <a href="index.php">Tiếp tục mua sắm</a></p>
                    <?php else: ?>
                        <table class="table align-middle">
                            <thead><tr><th>Sản phẩm</th><th>Giá</th><th>SL</th><th>Tổng</th><th></th></tr></thead>
                            <tbody>
                            <?php 
                            $grand_total = 0;
                            foreach($_SESSION['cart'] as $id => $qty): 
                                $res = $conn->query("SELECT * FROM products WHERE id=$id");
                                $p = $res->fetch_assoc();
                                $price = $p['sale_price'] ? $p['sale_price'] : $p['price'];
                                $sub = $price * $qty;
                                $grand_total += $sub;
                            ?>
                            <tr>
                                <td><img src="<?=$p['image']?>" width="50"> <?=$p['name']?></td>
                                <td><?=format_vnd($price)?></td>
                                <td>
                                    <form method="POST" class="d-flex">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?=$id?>">
                                        <input type="number" name="quantity" value="<?=$qty?>" class="form-control form-control-sm w-50 me-2" min="1">
                                        <button class="btn btn-sm btn-outline-secondary">Cập nhật</button>
                                    </form>
                                </td>
                                <td><?=format_vnd($sub)?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="product_id" value="<?=$id?>">
                                        <button class="btn btn-sm btn-danger">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4>Thông tin thanh toán</h4>
                    <hr>
                    <p class="d-flex justify-content-between"><span>Tạm tính:</span> <b><?=format_vnd($grand_total ?? 0)?></b></p>
                    <p class="d-flex justify-content-between"><span>Phí vận chuyển:</span> <b>30.000 ₫</b></p>
                    <h5 class="d-flex justify-content-between text-danger mt-3"><span>Tổng:</span> <b><?=format_vnd(($grand_total ?? 0) + 30000)?></b></h5>
                    
                    <form method="POST" class="mt-4">
                        <input type="hidden" name="total" value="<?=($grand_total ?? 0) + 30000?>">
                        <?php if(!empty($_SESSION['cart'])): ?>
                            <?php foreach($_SESSION['cart'] as $id => $qty): 
                                $price = $conn->query("SELECT IFNULL(sale_price, price) as p FROM products WHERE id=$id")->fetch_assoc()['p'];
                            ?>
                            <input type="hidden" name="price_<?=$id?>" value="<?=$price?>">
                            <?php endforeach; ?>
                            <button type="submit" name="checkout" class="btn btn-success w-100 btn-lg">ĐẶT HÀNG</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if(isset($success)): ?>
<!-- Hiệu ứng Cảm ơn -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var duration = 3 * 1000;
        var animationEnd = Date.now() + duration;
        var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 9999 };

        function randomInRange(min, max) {
          return Math.random() * (max - min) + min;
        }

        var interval = setInterval(function() {
          var timeLeft = animationEnd - Date.now();

          if (timeLeft <= 0) {
            return clearInterval(interval);
          }

          var particleCount = 50 * (timeLeft / duration);
          confetti(Object.assign({}, defaults, { particleCount,
            origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 }
          }));
          confetti(Object.assign({}, defaults, { particleCount,
            origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 }
          }));
        }, 250);
    });
    
    function closeThankYou() {
        var m = document.getElementById('thankYouModal');
        m.style.opacity = '0';
        setTimeout(function() { m.style.display = 'none'; }, 300);
    }
</script>

<div id="thankYouModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1000; display: flex; align-items: center; justify-content: center; opacity: 1; transition: opacity 0.3s ease;">
    <div style="background: #fff; padding: 40px; border-radius: 20px; text-align: center; max-width: 500px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
        <h1 style="color: #d4af37; font-family: 'Playfair Display', serif; margin-bottom: 20px;">Cảm Ơn Bạn!</h1>
        <p style="font-size: 1.1rem; color: #555;">Đơn hàng của bạn đã được đặt thành công.</p>
        <p style="color: #777; margin-bottom: 30px;">Chúng tôi sẽ chuẩn bị những chai rượu tuyệt hảo nhất và giao đến bạn sớm nhất có thể.</p>
        <a href="index.php" class="btn btn-dark px-4 py-2" style="background-color: #5c0617; border-radius: 30px; text-decoration: none; color: white;">Tiếp tục mua sắm</a>
        <button onclick="closeThankYou()" class="btn btn-outline-secondary px-4 py-2 ms-2" style="border-radius: 30px;">Đóng</button>
    </div>
</div>
<?php endif; ?>
</body>
</html>
