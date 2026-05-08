<?php
require 'config.php';

// Tìm kiếm
$search = isset($_GET['search']) ? $_GET['search'] : '';
$cat_id = isset($_GET['category']) ? $_GET['category'] : '';

// Lấy categories
$cats_result = $conn->query("SELECT * FROM categories");

// Truy vấn chung
$sql_base = "SELECT * FROM products WHERE 1=1 ";
if ($search) {
    $sql_base .= " AND name LIKE '%$search%' ";
}
if ($cat_id) {
    $sql_base .= " AND category_id = " . intval($cat_id);
}

// Hàm render product card
function render_product($row) {
    global $conn;
    $id = intval($row['id']);
    $rev_res = $conn->query("SELECT AVG(rating) as avg, COUNT(*) as cnt FROM reviews WHERE product_id = $id AND status = 'approved'");
    $rev_data = $rev_res->fetch_assoc();
    $avg = round($rev_data['avg'] ?: 0);
    $cnt = $rev_data['cnt'];
    $stars = str_repeat('★', $avg) . str_repeat('☆', 5 - $avg);

    echo '<div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm border-0 product-card">
                <a href="product_detail.php?id='.$row['id'].'" class="text-decoration-none text-dark d-block">
                    <img src="'.$row['image'].'" class="card-img-top" style="height:250px; object-fit:cover;" alt="..." onerror="this.src=\'https://placehold.co/500x500/maroon/white?text=Wine\'">
                    <div class="card-body text-center">
                        <h5 class="card-title text-truncate">'.$row['name'].'</h5>
                        <div class="text-warning mb-2" style="font-size: 0.9rem;">
                            '.$stars.' <span class="text-muted small">('.$cnt.')</span>
                        </div>
                </a>';
    if ($row['sale_price']) {
        echo '<p class="text-danger fw-bold mb-1">'.format_vnd($row['sale_price']).' <del class="text-muted small">'.format_vnd($row['price']).'</del></p>';
    } else {
        echo '<p class="text-danger fw-bold mb-1">'.format_vnd($row['price']).'</p>';
    }
    echo '      <form action="cart.php" method="POST">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="'.$row['id'].'">
                    <button type="submit" class="btn btn-dark w-100">Thêm Giỏ Hàng</button>
                </form>
                </div>
            </div>
          </div>';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>WINE SHOP - Rượu Vang Cao Cấp</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #fbf9f6; /* Soft warm off-white */
            font-family: 'Montserrat', sans-serif;
            color: #333;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Playfair Display', serif;
        }
        
        /* Navbar */
        .bg-dark {
            background: rgba(26, 26, 26, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        .navbar-brand {
            color: #d4af37 !important;
            font-size: 1.8rem;
            letter-spacing: 2px;
        }
        .nav-link {
            color: #e0e0e0 !important;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            transition: color 0.3s;
        }
        .nav-link:hover { color: #d4af37 !important; }
        
        /* Hero Section */
        .hero { 
            background: linear-gradient(rgba(26, 26, 26, 0.6), rgba(92, 6, 23, 0.6)), url('https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?w=1600') no-repeat center center/cover; 
            height: 550px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            text-align: center;
        }
        .hero h1 {
            font-size: 4.5rem;
            color: #d4af37; /* Gold */
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
            margin-bottom: 20px;
            letter-spacing: 2px;
        }
        .hero p {
            font-size: 1.3rem;
            font-weight: 300;
            letter-spacing: 1px;
            color: #f1dfa8;
        }
        
        /* Product Cards */
        .product-card {
            border: none;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            overflow: hidden;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(92, 6, 23, 0.15);
        }
        .card-img-top {
            transition: transform 0.6s ease;
        }
        .product-card:hover .card-img-top {
            transform: scale(1.08);
        }
        .card-title {
            color: #5c0617; /* Burgundy */
            font-weight: 600;
            margin-top: 10px;
        }
        
        /* Buttons */
        .btn-dark {
            background-color: #5c0617;
            border-color: #5c0617;
            border-radius: 30px;
            padding: 10px 20px;
            font-weight: 500;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-dark:hover {
            background-color: #d4af37;
            border-color: #d4af37;
            color: #1a1a1a;
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }
        .btn-outline-light, .btn-light {
            border-radius: 30px;
            padding: 8px 20px;
        }
        .btn-primary {
            background-color: #d4af37;
            border-color: #d4af37;
            color: #1a1a1a;
            border-radius: 30px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #e5c158;
            border-color: #e5c158;
            color: #1a1a1a;
        }
        .btn-danger {
            border-radius: 30px;
        }

        /* Titles */
        .section-title {
            color: #5c0617;
            font-size: 2.2rem;
            position: relative;
            display: inline-block;
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: #d4af37;
        }
        
        /* Footer */
        .footer-lux {
            background: linear-gradient(180deg, #1a1a1a 0%, #2c0e14 100%);
            border-top: 2px solid #d4af37;
            color: #fbf9f6;
        }
        .footer-lux h4 {
            color: #d4af37;
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">WINE SHOP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navb">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navb">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Danh Mục</a>
          <ul class="dropdown-menu">
            <?php while($c = $cats_result->fetch_assoc()) { ?>
            <li><a class="dropdown-item" href="?category=<?=$c['id']?>"><?=$c['name']?></a></li>
            <?php } ?>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link text-warning fw-bold" href="track_order.php" style="color: #d4af37 !important;">Lịch Sử Đơn Hàng</a>
        </li>
      </ul>
      <form class="d-flex me-3" method="GET">
        <input class="form-control me-2" type="search" name="search" placeholder="Tìm tên rượu..." value="<?=$search?>">
        <button class="btn btn-outline-light" type="submit">Tìm</button>
      </form>
      <div class="d-flex">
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
  </div>
</nav>

<!-- Slides/Hero -->
<?php if(!$search && !$cat_id): ?>
<div class="hero">
    <div>
        <h1 class="display-3 fw-bold">Hương Vị Tinh Tế</h1>
        <p class="lead">Khám phá bộ sưu tập rượu vang tuyệt hảo từ khắp nơi trên thế giới.</p>
    </div>
</div>

<!-- Lịch sử về các loại rượu -->
<div class="container my-5 py-5 border-bottom border-warning">
    <div class="text-center mb-5">
        <h3 class="section-title">Lịch Sử Khởi Nguồn Hương Vị</h3>
        <p class="text-muted w-75 mx-auto mt-3">Mỗi dòng rượu vang đều mang trong mình một câu chuyện lịch sử kéo dài hàng thế kỷ, đúc kết từ tinh hoa của đất trời và bàn tay tài hoa của những nghệ nhân nấu rượu.</p>
    </div>
    <div class="row align-items-center mb-5">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="https://images.unsplash.com/photo-1506377247377-2a5b3b417ebb?w=600" class="img-fluid rounded shadow-lg" alt="Vang đỏ" style="transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
        </div>
        <div class="col-md-6 px-md-5">
            <h4 class="mb-3 fw-bold" style="color: #5c0617; font-family: 'Playfair Display', serif;">Vang Đỏ (Red Wine)</h4>
            <p style="line-height: 1.8; color: #555;">Vang đỏ có lịch sử từ thời cổ đại (khoảng 6000 TCN tại Gruzia). Nó được người La Mã và Hy Lạp tôn sùng và lan truyền kỹ thuật trồng nho khắp châu Âu. Quá trình lên men vang đỏ giữ lại cả vỏ nho, tạo nên sắc đỏ ruby đặc trưng cùng cấu trúc tannin mạnh mẽ, mang lại cảm giác chát nhẹ và hương vị của trái cây đen bùng nổ.</p>
        </div>
    </div>
    <div class="row align-items-center mb-5 flex-row-reverse">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="https://images.unsplash.com/photo-1555581297-c2ff77db6384?w=600" class="img-fluid rounded shadow-lg" alt="Vang trắng" style="transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
        </div>
        <div class="col-md-6 px-md-5 text-md-end">
            <h4 class="mb-3 fw-bold" style="color: #d4af37; font-family: 'Playfair Display', serif;">Vang Trắng (White Wine)</h4>
            <p style="line-height: 1.8; color: #555;">Khác với vang đỏ, vang trắng thường được làm từ các giống nho vỏ xanh hoặc vàng, và được ép lấy nước cốt tinh khiết trước khi lên men. Với lịch sử phát triển mạnh ở vùng khí hậu mát mẻ như Đức và Bắc Pháp, vang trắng nổi tiếng với độ axit giòn tan, vị thanh mát của cam chanh và táo xanh, là sự kết hợp hoàn hảo cho các món hải sản.</p>
        </div>
    </div>
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="https://images.unsplash.com/photo-1599940824399-b87987ceb72a?w=600" class="img-fluid rounded shadow-lg" alt="Champagne" style="transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
        </div>
        <div class="col-md-6 px-md-5">
            <h4 class="mb-3 fw-bold" style="color: #5c0617; font-family: 'Playfair Display', serif;">Sâm-panh (Champagne)</h4>
            <p style="line-height: 1.8; color: #555;">Ra đời từ sự vô tình ở vùng Champagne, Pháp vào thế kỷ 17. Nhà tu hành Dom Pérignon từng thốt lên <i>"Tôi đang uống những vì sao"</i> khi lần đầu nếm thử loại rượu có bọt khí này. Quy trình sản xuất đòi hỏi sự tỉ mỉ tột độ với 2 lần lên men, biến Champagne trở thành biểu tượng của sự xa xỉ, của những bữa tiệc ăn mừng và sự chiến thắng.</p>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="container my-5">
    <?php if($search || $cat_id): ?>
        <h3 class="mb-4">Kết quả tìm kiếm:</h3>
        <div class="row">
            <?php
            $res = $conn->query($sql_base);
            if($res->num_rows > 0) {
                while($row = $res->fetch_assoc()) render_product($row);
            } else echo '<p>Không tìm thấy sản phẩm.</p>';
            ?>
        </div>
    <?php else: ?>
        
        <!-- Sản Phẩm Mới -->
        <div class="text-center mb-5 mt-4">
            <h3 class="section-title">Bộ Sưu Tập Mới</h3>
        </div>
        <div class="row">
            <?php 
            $res = $conn->query("SELECT * FROM products WHERE is_new = 1 LIMIT 4");
            while($row = $res->fetch_assoc()) render_product($row); 
            ?>
        </div>

        <!-- Sản Phẩm Khuyến Mãi -->
        <div class="text-center mb-5 mt-5 pt-4">
            <h3 class="section-title">Ưu Đãi Đặc Quyền</h3>
        </div>
        <div class="row">
            <?php 
            $res = $conn->query("SELECT * FROM products WHERE is_promo = 1 LIMIT 4");
            while($row = $res->fetch_assoc()) render_product($row); 
            ?>
        </div>

        <!-- Tất cả Sản Phẩm -->
        <div class="text-center mb-5 mt-5 pt-4">
            <h3 class="section-title">Tinh Hoa Rượu Vang</h3>
        </div>
        <div class="row">
            <?php 
            $res = $conn->query("SELECT * FROM products");
            while($row = $res->fetch_assoc()) render_product($row); 
            ?>
        </div>

    <?php endif; ?>
</div>

<!-- Liên Hệ -->
<div class="footer-lux p-5 mt-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-md-8">
                <h4 class="mb-3">Dịch Vụ Tư Vấn Độc Quyền</h4>
                <p class="mb-4" style="color: #bbb;">Để lại email và chúng tôi sẽ liên hệ để tư vấn dòng vang phù hợp nhất cho bộ sưu tập của bạn.</p>
                <form action="contact.php" method="POST" class="mx-auto" style="max-width: 500px;">
                    <input type="email" name="email" class="form-control mb-3 text-center" placeholder="Nhập Email của bạn" required>
                    <textarea name="message" class="form-control mb-3 text-center" rows="2" placeholder="Ghi chú (Tùy chọn)"></textarea>
                    <button type="submit" class="btn btn-primary px-5 py-2">GỬI YÊU CẦU</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Messenger Chat Plugin Code -->
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v17.0" nonce="abc"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
        to { transform: translateY(105vh) rotate(720deg); }
    }
</style>
<script>
    function createLeaf() {
        const leaf = document.createElement('div');
        leaf.className = 'gold-leaf';
        leaf.style.left = Math.random() * 100 + 'vw';
        leaf.style.animationDuration = Math.random() * 5 + 4 + 's';
        leaf.style.opacity = Math.random() * 0.5 + 0.3;
        leaf.style.transform = 'rotate(' + (Math.random() * 360) + 'deg)';
        document.body.appendChild(leaf);
        setTimeout(() => { leaf.remove(); }, 9000);
    }
    setInterval(createLeaf, 700); // Rơi với mật độ thưa hơn một chút để không rối mắt khách
</script>

</body>
</html>
