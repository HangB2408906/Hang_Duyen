<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang chủ - CTU Book Reviews</title>
  <link rel="stylesheet" href="/css/styles-base.css">
  <link rel="stylesheet" href="/css/styles-category.css">
  <link rel="stylesheet" href="/css/styles-product.css">
  <link rel="stylesheet" href="/css/styles-modal.css">
  <link rel="stylesheet" href="/css/styles-notification.css">
  <link rel="stylesheet" href="/css/styles-search.css">
  <link rel="stylesheet" href="/css/styles-responsive.css">
  <link rel="stylesheet" href="/css/styles-carousel.css">
  <link rel="stylesheet" href="/css/styles-home.css">
  <link rel="icon" href="/images/logo.png" type="image/x-icon">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="/css/styles-homebanner.css">
  <link rel="stylesheet" href="/css/styles-home-backtotop.css">
</head>

<body>
  <header>
    <div class="container-hf">
      <div class="header-wrapper">
        <div class="logo">
          <h1>
            <a class="logo" href="/">
              <img src="/images/logo.png" alt="Logo">
              CTU Reviews
            </a>
          </h1>
        </div>
        <nav>
          <ul class="nav-links">
            <li><a href="/" class="active">Trang Chủ</a></li>
            <li><a href="/tu-sach">Tủ Sách</a></li>
            <li><a href="/viet-cam-nhan">Viết Cảm Nhận</a></li>
            <li><a href="/gioi-thieu">Giới Thiệu</a></li>
          </ul>
        </nav>
        <div class="header-icons">
          <a href="#" class="search-icon"><i class="fas fa-search"></i></a>
          <?php if (isset($_SESSION['user'])): ?>
            <a href="/ho-so" class="auth-link"><i class="fas fa-user-circle"></i> Xin chào, <?= htmlspecialchars($_SESSION['user']['username']) ?></a>
          <?php else: ?>
            <a href="/dang-nhap" class="auth-link"><i class="fas fa-user"></i> Đăng Nhập</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </header>