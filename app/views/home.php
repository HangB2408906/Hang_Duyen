<?php include_once __DIR__ . '/layouts/header.php'; ?>

<div class="container-hf">
  <div class="banner">
    <div class="slides" id="slides-home-banner">
      <div class="slide active">
        <img src="/images/home-banner6.png" alt="Banner 1">
        <div class="banner-content">
          <h1>Chia sẻ góc nhìn</h1>
          <p class="sub-text">Nơi sinh viên CTU thảo luận và đánh giá các đầu giáo trình học tập</p>
        </div>
      </div>

      <div class="slide">
        <img src="/images/home-banner7.png" alt="Banner 2">
        <div class="banner-content">
          <h1>Kết nối tri thức sinh viên</h1>
          <p class="sub-text">Tìm kiếm những bài review chất lượng trước khi chọn tài liệu học tập</p>
        </div>
      </div>
    </div>
    <button class="prev" onclick="prevSlide()">❮</button>
    <button class="next" onclick="nextSlide()">❯</button>
  </div>
</div>

<div class="container-hf">
  <section class="category-section">
    <h2 class="section-title">Đơn vị đào tạo</h2>
    <div class="category-grid">
      <div class="category-card">
        <div class="image-wrapper">
          <img src="/images/thuy_san.jpg" class="category-image" alt="Trường Thủy Sản">
          <div class="overlay">
            <h3>Trường Thủy Sản</h3>
            <a href="/tu-sach?category=truong-thuy-san" class="shop-now-btn">Xem tủ sách</a>
          </div>
        </div>
      </div>

      <div class="category-card">
        <div class="image-wrapper">
          <img src="/images/cntt_va_tt.jpg" class="category-image" alt="Trường CNTT & TT">
          <div class="overlay">
            <h3>Trường CNTT & TT</h3>
            <a href="/tu-sach?category=truong-cntt" class="shop-now-btn">Xem tủ sách</a>
          </div>
        </div>
      </div>

      <div class="category-card">
        <div class="image-wrapper">
          <img src="/images/kinh_te.jpg" class="category-image" alt="Trường Kinh Tế">
          <div class="overlay">
            <h3>Trường Kinh Tế</h3>
            <a href="/tu-sach?category=truong-kinhte" class="shop-now-btn">Xem tủ sách</a>
          </div>
        </div>
      </div>

      <div class="category-card">
        <div class="image-wrapper">
          <img src="/images/su_pham.jpg" class="category-image" alt="Trường Sư Phạm">
          <div class="overlay">
            <h3>Trường Sư Phạm</h3>
            <a href="/tu-sach?category=truong-supham" class="shop-now-btn">Xem tủ sách</a>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<div class="container-hf">
  <section>
    <div class="category-section">
      <h2 class="section-title">Giáo Trình Đánh Giá Cao</h2>
    </div>
    <div class="product-carousel-container" id="featured-products">
      <button class="carousel-nav prev-btn"><i class="fas fa-chevron-left"></i></button>
      <div class="product-carousel-wrapper">
        </div>
      <button class="carousel-nav next-btn"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="modal" id="productModal"></div>
  </section>
</div>

<div class="container-hf">
  <section class="recent-reviews-section" style="margin-top: 40px; margin-bottom: 40px;">
    <h2 class="section-title">Cảm Nhận Mới Nhất</h2>
    <div class="reviews-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
      
      <div class="review-card" style="border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: #fff;">
        <h3 style="font-size: 1.1rem; color: #007bff;">Giáo trình Kỹ thuật lập trình</h3>
        <p class="reviewer" style="font-size: 0.85rem; color: #666;">Bởi: <strong>Nguyễn Văn A</strong> - <span style="color: #ffc107;">★★★★★</span></p>
        <p class="review-text" style="font-size: 0.95rem; margin-top: 10px;">Sách viết rất dễ hiểu, các bài tập thực hành bám sát đề thi cuối kỳ của trường...</p>
        <a href="/tu-sach/chi-tiet?id=1" style="font-size: 0.9rem; text-decoration: none; color: #28a745; display: inline-block; margin-top: 10px;">Xem toàn bộ đánh giá ❯</a>
      </div>

    </div>
  </section>
</div>

<section class="special-offer" style="background: #f8f9fa; padding: 40px 0; text-align: center;">
  <div class="container-hf">
    <div class="offer-content">
      <h2 class="section-title">Bạn đã đọc cuốn sách nào gần đây?</h2>
      <p style="margin-bottom: 20px;">Hãy chia sẻ cảm nhận của bạn để giúp các bạn khóa sau có sự chuẩn bị học tập tốt hơn!</p>
      <a href="/viet-cam-nhan" class="btn" style="background: #007bff; color: white; padding: 10px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;">Viết Review Ngay</a>
    </div>
  </div>
</section>

<?php include_once __DIR__ . '/layouts/footer.php'; ?>