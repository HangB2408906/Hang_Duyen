<?php include_once __DIR__ . '/layouts/header.php'; ?>

<main style="background-color: #f8f9fa; padding: 40px 0; min-height: calc(100vh - 400px);">
  <div class="container-hf" style="max-width: 800px; margin: 0 auto; padding: 0 20px;">
    
    <div class="breadcrumb" style="font-size: 0.9rem; color: #666; margin-bottom: 20px;">
      <a href="/" style="color: #007bff; text-decoration: none;">Trang chủ</a> / 
      <a href="/tu-sach" style="color: #007bff; text-decoration: none;">Tủ sách</a> / 
      <span>Viết cảm nhận</span>
    </div>

    <div class="review-form-container" style="background: #ffffff; padding: 35px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e5e7eb;">
      
      <div class="book-summary-card" style="display: flex; gap: 20px; padding-bottom: 25px; border-bottom: 1px solid #eee; margin-bottom: 25px; align-items: center;">
        <img src="/images/books/giao-trinh-mac-lenin.jpg" alt="Bìa sách" style="width: 70px; height: 100px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div>
          <span style="font-size: 0.85rem; color: #fd7e14; font-weight: 600; background: #fff3cd; padding: 3px 8px; border-radius: 4px;">Khối Đại Cương</span>
          <h2 style="font-size: 1.3rem; font-weight: 700; color: #1f2937; margin: 5px 0 2px 0;">Giáo trình Triết học Mác - Lênin</h2>
          <p style="font-size: 0.9rem; color: #6b7280; margin: 0;">Chủ biên: Bộ Giáo dục và Đào tạo</p>
        </div>
      </div>

      <h3 style="font-size: 1.2rem; font-weight: 600; color: #333; margin-bottom: 20px;">Chia sẻ trải nghiệm học tập của bạn</h3>

      <form id="submit-review-form" method="POST" action="/xu-ly-them-review" style="display: flex; flex-direction: column; gap: 20px;">
        
        <input type="hidden" name="book_id" value="1">

        <div class="form-group">
          <label style="display: block; font-weight: 500; margin-bottom: 8px; color: #4b5563;">Mức độ hài lòng / Đánh giá điểm số <span style="color: #dc3545;">*</span></label>
          <div class="star-rating" style="display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; font-size: 1.8rem;">
            
            <input type="radio" id="star5" name="rating" value="5" style="display: none;" required />
            <label for="star5" class="fas fa-star" style="color: #ccc; cursor: pointer; transition: color 0.2s;" title="Xuất sắc - Rất đáng học"></label>
            
            <input type="radio" id="star4" name="rating" value="4" style="display: none;" />
            <label for="star4" class="fas fa-star" style="color: #ccc; cursor: pointer; transition: color 0.2s;" title="Tốt - Dễ tiếp thu"></label>
            
            <input type="radio" id="star3" name="rating" value="3" style="display: none;" />
           <label for="star3" class="fas fa-star" style="color: #ccc; cursor: pointer; transition: color 0.2s;" title="Bình thường - Đầy đủ kiến thức"></label>
            <input type="radio" id="star2" name="rating" value="2" style="display: none;" />
            <label for="star2" class="fas fa-star" style="color: #ccc; cursor: pointer; transition: color 0.2s;" title="Khó hiểu - Khó tiếp cận"></label>
            
            <input type="radio" id="star1" name="rating" value="1" style="display: none;" />
            <label for="star1" class="fas fa-star" style="color: #ccc; cursor: pointer; transition: color 0.2s;" title="Kém chất lượng"></label>
          </div>
        </div>

        <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
          <label for="review-title" style="font-weight: 500; color: #4b5563;">Tiêu đề tóm tắt cảm nhận <span style="color: #dc3545;">*</span></label>
          <input type="text" id="review-title" name="title" placeholder="Ví dụ: Tài liệu cực kỳ hữu ích cho mùa thi, tóm tắt dễ hiểu..." required style="padding: 10px 14px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
        </div>

        <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
          <label for="review-content" style="font-weight: 500; color: #4b5563;">Nội dung nhận xét chi tiết <span style="color: #dc3545;">*</span></label>
          <textarea id="review-content" name="content" rows="6" placeholder="Hãy chia sẻ cảm nhận của bạn về cách trình bày, nội dung kiến thức, hoặc mẹo học tốt cuốn giáo trình/tài liệu này để giúp đỡ các bạn sinh viên khóa sau..." required style="padding: 12px 14px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box; font-family: inherit; line-height: 1.5;"></textarea>
          <p style="font-size: 0.8rem; color: #6b7280; margin: 0; text-align: right;">Khuyến khích viết trên 50 từ để bài review có chất lượng tốt nhất.</p>
        </div>

        <div class="form-actions" style="display: flex; gap: 15px; margin-top: 10px;">
          <a href="javascript:history.back()" style="flex: 1; text-align: center; background: #f3f4f6; color: #4b5563; padding: 12px; border-radius: 6px; text-decoration: none; font-weight: 500; border: 1px solid #e5e7eb; transition: background 0.2s;">Hủy bỏ</a>
          <button type="submit" style="flex: 2; background: #007bff; color: white; padding: 12px; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s;">Đăng bài cảm nhận</button>
        </div>

      </form>
    </div>
  </div>
</main>

<style>
  /* Hiệu ứng chọn sao: Khi rê chuột (hover) hoặc khi chọn (checked) */
  .star-rating input:checked ~ label,
  .star-rating label:hover,
  .star-rating label:hover ~ label {
    color: #ffc107 !important; /* Đổi màu xám sang màu vàng óng */
  }
</style>

<script src="/js/script-search.js"></script>
<script>
  // Chặn kiểm tra tính hợp lệ dữ liệu trước khi gửi lên PHP Controller xử lý
  document.getElementById('submit-review-form').addEventListener('submit', function(e) {
    const ratingSelected = document.querySelector('input[name="rating"]:checked');
    if (!ratingSelected) {
      e.preventDefault();
      alert('Vui lòng chọn mức độ đánh giá bằng số sao trước khi đăng bài!');
    }
  });
</script>

<?php include_once __DIR__ . '/layouts/footer.php'; ?>