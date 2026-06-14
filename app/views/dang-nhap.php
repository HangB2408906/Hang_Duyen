<?php include_once __DIR__ . '/layouts/header.php'; ?>

<main style="background-color: #f4f6f9; padding: 60px 0; min-height: calc(100vh - 400px); display: flex; align-items: center; justify-content: center;">  
  <section class="auth-section" style="width: 100%; max-width: 450px; padding: 0 20px;">
    <div class="form-container" style="background: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border: 1px solid #e5e7eb;">
      <h2 style="font-size: 1.8rem; font-weight: 700; color: #1f2937; margin-bottom: 25px; text-align: center;">Đăng nhập</h2>
      
      <form id="login-form" class="auth-form" method="POST" action="/xu-ly-dang-nhap" style="display: flex; flex-direction: column; gap: 20px;">
        
        <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
          <label for="loginInput" style="font-weight: 500; font-size: 0.95rem; color: #4b5563;">Tên tài khoản hoặc Email sinh viên</label>
          <input type="text" id="loginInput" name="login_input" placeholder="Nhập tài khoản hoặc email..." required style="padding: 11px 15px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
          <div class="message" id="loginInput-msg" style="font-size: 0.85rem; margin-top: 2px;"></div>
        </div>
        
        <div class="form-group" style="display: flex; flex-direction: column; gap: 6px;">
          <div style="display: flex; justify-content: space-between; align-items: center;">
            <label for="password" style="font-weight: 500; font-size: 0.95rem; color: #4b5563;">Mật khẩu</label>
            <a href="/quen-mat-khau" style="font-size: 0.85rem; color: #007bff; text-decoration: none;">Quên mật khẩu?</a>
          </div>
          <input type="password" id="password" name="password" placeholder="Nhập mật khẩu..." required style="padding: 11px 15px; border: 1px solid #ccc; border-radius: 6px; font-size: 0.95rem; width: 100%; box-sizing: border-box;">
          <div class="message" id="pass-msg" style="font-size: 0.85rem; margin-top: 2px;"></div>
        </div>
        
        <div class="checkbox-group" style="display: flex; align-items: center; gap: 8px; user-select: none;">
          <input type="checkbox" id="remember-me" name="remember_me" style="width: 16px; height: 16px; cursor: pointer;">
          <label for="remember-me" style="font-size: 0.9rem; color: #4b5563; cursor: pointer;">Duy trì đăng nhập trên thiết bị này</label>
        </div>
        
        <button type="submit" style="background: #007bff; color: #ffffff; padding: 12px; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; margin-top: 5px;">Đăng nhập</button>
      </form>
      
      <div class="auth-footer" style="margin-top: 25px; text-align: center; border-top: 1px solid #f3f4f6; padding-top: 20px; font-size: 0.9rem; color: #6b7280;">
        <p>Bạn chưa có tài khoản học viên? <a href="/dang-ky" style="color: #007bff; text-decoration: none; font-weight: 500;">Đăng ký tại đây</a></p>
      </div>
    </div>  
  </section>
</main>

<script src="/js/script-search.js"></script>
<script src="/js/script-login.js"></script>
<script src="/js/script-notification.js"></script>

<?php include_once __DIR__ . '/layouts/footer.php'; ?>