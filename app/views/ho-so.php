<?php include_once __DIR__ . '/layouts/header.php'; ?>

<main>
  <section class="page-header" style="background: #f8f9fa; padding: 20px 0; border-bottom: 1px solid #eee;">
    <div class="container-hf" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
      <h1 style="font-size: 1.8rem; margin-bottom: 5px; color: #333;">Tài khoản của tôi</h1>
      <div class="breadcrumb" style="font-size: 0.9rem; color: #666;">
        <a href="/" style="color: #007bff; text-decoration: none;">Trang chủ</a> / <span>Tài khoản</span>
      </div>
    </div>
  </section>

  <section class="account-section" style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    <div class="container-hf">
      <div class="account-container" style="display: flex; gap: 30px;">
        
        <div class="account-sidebar" style="flex: 1; min-width: 260px; background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 20px; height: fit-content;">
          <div class="user-profile" style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee; margin-bottom: 20px;">
            <div class="profile-image" style="margin-bottom: 10px;">
              <img src="/images/logo/avt.png" alt="Avatar" id="sidebar-avatar" style="width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 2px solid #007bff;">
            </div>
            <h3 class="user-name" id="sidebar-name" style="font-size: 1.1rem; font-weight: 600; color: #333;">
              <?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['username']) : 'Thành viên CTU' ?>
            </h3>
          </div>
          
          <div class="account-menu" style="display: flex; flex-direction: column; gap: 5px;">
            <a href="#" class="account-menu-item active" data-tab="dashboard" style="padding: 12px 15px; text-decoration: none; color: #333; display: flex; align-items: center; gap: 10px; border-radius: 6px; font-weight: 500;">
              <i class="fas fa-tachometer-alt" style="color: #007bff; width: 20px;"></i> Tổng quan
            </a>
            <a href="#" class="account-menu-item" data-tab="profile" style="padding: 12px 15px; text-decoration: none; color: #555; display: flex; align-items: center; gap: 10px; border-radius: 6px;">
              <i class="fas fa-user-circle" style="color: #6c757d; width: 20px;"></i> Thông tin cá nhân
            </a>
            <a href="#" class="account-menu-item" data-tab="my-reviews" style="padding: 12px 15px; text-decoration: none; color: #555; display: flex; align-items: center; gap: 10px; border-radius: 6px;">
              <i class="fas fa-comment-alt" style="color: #28a745; width: 20px;"></i> Nhận xét đã đăng
            </a>
            <a href="#" class="account-menu-item" data-tab="suggest-book" style="padding: 12px 15px; text-decoration: none; color: #555; display: flex; align-items: center; gap: 10px; border-radius: 6px;">
              <i class="fas fa-book-medical" style="color: #fd7e14; width: 20px;"></i> Đóng góp sách mới
            </a>
            <a href="#" class="account-menu-item" data-tab="password" style="padding: 12px 15px; text-decoration: none; color: #555; display: flex; align-items: center; gap: 10px; border-radius: 6px;">
              <i class="fas fa-lock" style="color: #dc3545; width: 20px;"></i> Đổi mật khẩu
            </a>
            <a href="/dang-xuat" class="account-menu-item logout-btn" style="padding: 12px 15px; text-decoration: none; color: #e60000; display: flex; align-items: center; gap: 10px; border-radius: 6px; margin-top: 15px; border-top: 1px solid #eee;">
              <i class="fas fa-sign-out-alt" style="width: 20px;"></i> Đăng xuất
            </a>
          </div>
        </div>
        
        <div class="account-content" style="flex: 3; background: #fff; border: 1px solid #eee; border-radius: 8px; padding: 25px;">
          
          <div class="account-tab" id="dashboard">
            <div class="account-card welcome-card" style="background: linear-gradient(135deg, #e0f2fe, #f0fdf4); padding: 25px; border-radius: 8px; margin-bottom: 25px;">
              <div class="welcome-header" style="display: flex; align-items: center; gap: 20px;">
                <div class="welcome-avatar">
                  <img src="/images/logo/avt.png" alt="Avatar" id="dashboard-avatar" style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover;">
                </div>
                <div class="welcome-text">
                  <h2 style="font-size: 1.4rem; color: #1e3a8a; margin-bottom: 5px;">Xin chào, <span id="user-name"><?= isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['username']) : 'Sinh viên CTU' ?></span>!</h2>
                  <p style="color: #4b5563; font-size: 0.95rem;">Chào mừng bạn đến với không gian quản lý đóng góp tri thức.</p>
                </div>
              </div>
              
              <div class="account-summary" style="display: flex; gap: 20px; margin-top: 25px;">
                <div class="summary-item" style="flex: 1; background: #fff; padding: 15px; border-radius: 6px; border: 1px solid #e5e7eb; display: flex; align-items: center; gap: 15px;">
                  <i class="fas fa-comments" style="font-size: 1.8rem; color: #28a745;"></i>
                  <div class="summary-info">
                    <h3 style="font-size: 0.9rem; color: #6b7280; margin-bottom: 3px;">Review đã viết</h3>
                    <p id="review-count" style="font-size: 1.3rem; font-weight: 700; color: #1f2937;">0</p>
                  </div>
                </div>
                <div class="summary-item" style="flex: 1; background: #fff; padding: 15px; border-radius: 6px; border: 1px solid #e5e7eb; display: flex; align-items: center; gap: 15px;">
                  <i class="fas fa-book" style="font-size: 1.8rem; color: #fd7e14;"></i>
                  <div class="summary-info">
                    <h3 style="font-size: 0.9rem; color: #6b7280; margin-bottom: 3px;">Sách đã đề xuất</h3>
                    <p id="suggested-count" style="font-size: 1.3rem; font-weight: 700; color: #1f2937;">0</p>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="account-card">
              <h2 class="card-title" style="font-size: 1.2rem; font-weight: 600; margin-bottom: 15px; color: #333; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px;">Các đánh giá mới nhất của bạn</h2>
              <div class="recent-reviews" id="recent-reviews-list">
                <div class="empty-state" style="text-align: center; padding: 30px 0; color: #9ca3af;">
                  <i class="fas fa-comment-slash" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                  <p style="margin-bottom: 15px;">Bạn chưa thực hiện bài viết cảm nhận nào.</p>
                  <a href="/tu-sach" class="btn" style="background: #007bff; color: white; padding: 8px 20px; text-decoration: none; border-radius: 4px; font-size: 0.9rem; display: inline-block;">Khám phá tủ sách ngay</a>
                </div>
              </div>
            </div>
          </div>
          
          <div class="account-tab" id="profile" style="display: none;">
            <form id="profile-form" class="account-form" style="display: flex; flex-direction: column; gap: 20px;">
              <div class="account-card">
                <h2 class="card-title" style="font-size: 1.2rem; font-weight: 600; margin-bottom: 20px; color: #333; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px;">Thông tin cá nhân</h2>
                
                <div class="form-group" style="margin-bottom: 15px;">
                  <label for="display-name" style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.95rem;">Họ và Tên</label>
                  <input type="text" id="display-name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                  <label for="email" style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.95rem;">Email học viên (@student.ctu.edu.vn)</label>
                  <div class="input-icon-wrapper" style="position: relative;">
                    <input type="email" id="email" disabled style="width: 100%; padding: 10px; border: 1px solid #eee; border-radius: 6px; background: #f9fafb; color: #6b7280;">
                    <i class="fas fa-lock lock-icon" style="position: absolute; right: 15px; top: 14px; color: #9ca3af;"></i>
                  </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                  <label for="major" style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.95rem;">Chuyên ngành học</label>
                  <input type="text" id="major" placeholder="Ví dụ: Kỹ thuật phần mềm" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                </div>

                <button type="submit" class="btn" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-size: 0.95rem; font-weight: 500; cursor: pointer; width: 100%;">
                  <i class="fas fa-save" style="margin-right: 5px;"></i> Lưu cập nhật thông tin
                </button>
              </div>
            </form>
          </div>
          
          <div class="account-tab" id="my-reviews" style="display: none;">
            <div class="account-card">
              <h2 class="card-title" style="font-size: 1.2rem; font-weight: 600; margin-bottom: 20px; color: #333; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px;">Lịch sử bài nhận xét của bạn</h2>
              <div class="reviews-list" id="full-reviews-list">
                <div class="empty-state" style="text-align: center; padding: 30px 0; color: #9ca3af;">
                  <i class="fas fa-comments" style="font-size: 2.5rem; margin-bottom: 10px;"></i>
                  <p>Bạn chưa thực hiện đánh giá nào.</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="account-tab" id="suggest-book" style="display: none;">
            <div class="account-card">
              <h2 class="card-title" style="font-size: 1.2rem; font-weight: 600; margin-bottom: 20px; color: #333; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px;">Đề xuất thêm Giáo trình / Tài liệu học tập</h2>
              
              <form id="suggest-book-form" class="admin-form" style="display: flex; flex-direction: column; gap: 15px;">
                <div class="form-group">
                  <label for="book-image" style="display: block; margin-bottom: 5px; font-weight: 500;">Hình ảnh bìa sách (Tùy chọn)</label>
                  <input type="file" id="book-image" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
                </div>
                
                <div class="form-row" style="display: flex; gap: 20px;">
                  <div class="form-group" style="flex: 2;">
                    <label for="book-name" style="display: block; margin-bottom: 5px; font-weight: 500;">Tên giáo trình / tài liệu</label>
                    <input type="text" id="book-name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                  </div>
                  <div class="form-group" style="flex: 1;">
                    <label for="book-author" style="display: block; margin-bottom: 5px; font-weight: 500;">Tác giả / Chủ biên</label>
                    <input type="text" id="book-author" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                  </div>
                </div>

                <div class="form-group">
                  <label for="book-category" style="display: block; margin-bottom: 5px; font-weight: 500;">Khoa / Trường đào tạo phụ trách giảng dạy</label>
                  <select id="book-category" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
                    <option value="Dai cuong">Khối Kiến thức Đại cương</option>
                    <option value="Thuy san">Trường Thủy sản</option>
                    <option value="CNTT">Trường Công nghệ Thông tin và Truyền thông</option>
                    <option value="Kinh te">Trường Kinh tế</option>
                    <option value="Su pham">Trường Sư phạm</option>
                    <option value="Bach Khoa">Trường Bách Khoa</option>
                    <option value="CS Hau Giang">Cơ sở Hậu Giang</option>
                  </select>
                </div>
                
                <div class="form-group">
                  <label for="book-desc" style="display: block; margin-bottom: 5px; font-weight: 500;">Mô tả sơ lược về môn học/sách này</label>
                  <textarea id="book-desc" rows="4" placeholder="Môn học này thuộc học kỳ mấy, cung cấp khối kiến thức cốt lõi gì..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit;"></textarea>
                </div>
                
                <button type="submit" class="btn" style="background: #fd7e14; color: white; padding: 12px; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">Gửi yêu cầu đề xuất sách</button>
              </form>
            </div>

            <div class="account-card" style="margin-top: 25px;">
              <h2 class="card-title" style="font-size: 1.1rem; font-weight: 600; margin-bottom: 15px; color: #333;">Sách bạn đã đề xuất và trạng thái phê duyệt</h2>
              <div id="suggested-books-list">
                <p style="color: #666; font-size: 0.9rem; font-style: italic;">Chưa có dữ liệu đề xuất.</p>
              </div>
            </div>
          </div>
          
          <div class="account-tab" id="password" style="display: none;">
            <div class="account-card">
              <h2 class="card-title" style="font-size: 1.2rem; font-weight: 600; margin-bottom: 20px; color: #333; border-bottom: 2px solid #f3f4f6; padding-bottom: 10px;">Thay đổi mật khẩu tài khoản</h2>
              <form id="password-form" class="account-form" style="display: flex; flex-direction: column; gap: 15px;">
                <div class="form-group">
                  <label for="current-password" style="display: block; margin-bottom: 5px; font-weight: 500;">Mật khẩu hiện tại</label>
                  <input type="password" id="current-password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                </div>
                
                <div class="form-group">
                  <label for="new-password" style="display: block; margin-bottom: 5px; font-weight: 500;">Mật khẩu mới</label>
                  <input type="password" id="new-password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                  <p class="form-hint" style="font-size: 0.8rem; color: #6b7280; margin-top: 5px;">Mật khẩu bảo mật tối thiểu 8 ký tự, gồm cả chữ và số.</p>
                </div>
                
                <div class="form-group">
                  <label for="confirm-password" style="display: block; margin-bottom: 5px; font-weight: 500;">Nhập lại mật khẩu mới để xác nhận</label>
                  <input type="password" id="confirm-password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                </div>
                
                <button type="submit" class="btn" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-size: 0.95rem; font-weight: 500; cursor: pointer;">Đổi mật khẩu</button>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</main>

<script src="/js/script-search.js"></script>
<script src="/js/script-account-form.js"></script>
<script src="/js/script-account-init.js"></script>

<?php include_once __DIR__ . '/layouts/footer.php'; ?>