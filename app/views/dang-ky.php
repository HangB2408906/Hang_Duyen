<?php include_once __DIR__ . '/layouts/header.php'; ?>

<main style="background-color: #f4f6f9; padding: 50px 0; min-height: calc(100vh - 400px); display: flex; align-items: center; justify-content: center;">  
  <section class="auth-section" style="width: 100%; max-width: 500px; padding: 0 20px;">
    <div class="form-container" style="background: #ffffff; padding: 35px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border: 1px solid #e5e7eb;">
      <h2 style="font-size: 1.8rem; font-weight: 700; color: #1f2937; margin-bottom: 25px; text-align: center;">Tạo tài khoản mới</h2>
      
      <form id="register-form" class="auth-form" method="POST" action="/xu-ly-dang-ky" style="display: flex; flex-direction: column; gap: 16px;">
        
        <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
          <label style="font-weight: 500; font-size: 0.95rem; color: #4b5563;">Họ và Tên <span class="note" style="color: #dc3545;">*</span></label>
          <input type="text" id="register-last-name" name="fullname" placeholder="Ví dụ: Nguyễn Văn A" required style="padding: 10px 14px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
          <div class="message" id="name-msg" style="font-size: 0.85rem; margin-top: 2px;"></div>
        </div>

        <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
          <label style="font-weight: 500; font-size: 0.95rem; color: #4b5563;">Mã số sinh viên (MSSV) <span class="note" style="color: #dc3545;">*</span></label>
          <input type="text" id="register-mssv" name="mssv" placeholder="Ví dụ: B220XXXX" required style="padding: 10px 14px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
          <div class="message" id="mssv-msg" style="font-size: 0.85rem; margin-top: 2px;"></div>
        </div>

        <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
          <label style="font-weight: 500; font-size: 0.95rem; color: #4b5563;">Email sinh viên <span class="note" style="color: #dc3545;">*</span></label>
          <input type="email" id="register-email" name="email" placeholder="username@student.ctu.edu.vn" required style="padding: 10px 14px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
          <div class="message" id="email-msg" style="font-size: 0.85rem; margin-top: 2px;"></div>
        </div>

        <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
          <label style="font-weight: 500; font-size: 0.95rem; color: #4b5563;">Mật khẩu <span class="note" style="color: #dc3545;">*</span></label>
          <input type="password" id="register-password" name="password" placeholder="Tối thiểu 8 ký tự, bao gồm chữ và số" required style="padding: 10px 14px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
          <div class="message" id="pass-msg" style="font-size: 0.85rem; margin-top: 2px;"></div>
        </div>

        <div class="form-group" style="display: flex; flex-direction: column; gap: 5px;">
          <label style="font-weight: 500; font-size: 0.95rem; color: #4b5563;">Nhập lại mật khẩu <span class="note" style="color: #dc3545;">*</span></label>
          <input type="password" id="register-confirm-password" name="confirm_password" placeholder="Xác nhận lại mật khẩu phía trên" required style="padding: 10px 14px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
          <div class="message" id="confirm-msg" style="font-size: 0.85rem; margin-top: 2px;"></div>
        </div>

        <div class="checkbox-group" style="display: flex; align-items: flex-start; gap: 8px; margin-top: 5px; user-select: none;">
          <input type="checkbox" id="register-terms" name="terms_agreed" value="1" required style="width: 16px; height: 16px; margin-top: 3px; cursor: pointer;">
          <label for="register-terms" style="font-size: 0.9rem; color: #4b5563; line-height: 1.4; cursor: pointer;">
            Tôi đồng ý tuân thủ quy chế và <a class="txt-primary" href="/dieu-khoan" style="color: #007bff; text-decoration: none; font-weight: 600;">Chính sách cộng đồng review của CTU Books <span class="note" style="color: #dc3545;">*</span></a>
          </label>
        </div>

        <button type="submit" id="btn-submit" style="background: #28a745; color: #ffffff; padding: 12px; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; margin-top: 10px; width: 100%;">Tiến hành đăng ký</button>
      </form>

      <div class="auth-footer" style="margin-top: 25px; text-align: center; border-top: 1px solid #f3f4f6; padding-top: 20px; font-size: 0.9rem; color: #6b7280;">
        <p>Bạn đã kích hoạt tài khoản trước đó? <a href="/dang-nhap" style="color: #007bff; text-decoration: none; font-weight: 500;">Đăng nhập tại đây</a></p>
      </div>
    </div>  
  </section>
</main>

<script src="/js/script-search.js"></script>
<script src="/js/script-logup.js"></script>
<script src="/js/script-notification.js"></script>

<?php include_once __DIR__ . '/layouts/footer.php'; ?>