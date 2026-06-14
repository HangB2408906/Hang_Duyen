<?php include_once __DIR__ . '/layouts/header.php'; ?>

<main style="display: flex; gap: 30px; max-width: 1200px; margin: 40px auto; padding: 0 20px;">
  
  <aside class="p-sidebar" style="flex: 1; min-width: 250px; border-right: 1px solid #eee; padding-right: 20px;">
    <h3 style="font-size: 1.2rem; margin-bottom: 20px; color: #333; font-weight: 600;">Danh mục tủ sách</h3>
    <ul class="danhmuc" style="list-style: none; padding: 0; margin: 0;">
      <li data-category="all" class="active" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px; font-weight: 500;">Tất cả giáo trình</li>
      <li data-category="truong-thuy-san" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px;">Trường Thủy Sản</li>
      <li data-category="truong-cntt" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px;">Trường CNTT & TT</li>
      <li data-category="truong-kinhte" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px;">Trường Kinh Tế</li>
      <li data-category="truong-supham" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px;">Trường Sư Phạm</li>
      <li data-category="truong-bach-khoa" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px;">Trường Bách Khoa</li>
      <li data-category="cs-hau-giang" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px;">Cơ sở Hậu Giang</li>
      <li data-category="dai-cuong" style="padding: 10px 15px; cursor: pointer; border-radius: 4px; margin-bottom: 5px;">Khối kiến thức Đại cương</li> 
    </ul>
  </aside>

  <section style="flex: 3;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2 style="font-size: 1.5rem; font-weight: 700; color: #222;">Tủ Sách Sinh Viên</h2>
      <span style="color: #666; font-size: 0.9rem;">Hiển thị giáo trình học tập</span>
    </div>

    <div class="products" id="products-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px;">
      
      <div class="card view-info" style="border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fff; text-align: center; transition: all 0.3s ease;">
        <img src="/images/book-2.png" alt="Đại số tuyến tính" style="max-width: 100%; height: 180px; object-fit: contain; margin-bottom: 15px;">
        <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 8px; color: #333;">Đại số tuyến tính</h4>
        <div class="rating" style="color: #ffc107; font-size: 0.9rem; margin-bottom: 10px;">
          ★★★★★ <span style="color: #666; font-size: 0.8rem;">(12 nhận xét)</span>
        </div>
        <a href="/tu-sach/chi-tiet?id=1" class="btn-xem-review" style="display: block; padding: 8px 0; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: 500;">Xem Review</a>
      </div>

      <div class="card" style="border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fff; text-align: center; transition: all 0.3s ease;">
        <img src="/images/home-banner-1.jpg" alt="Giải tích 1" style="max-width: 100%; height: 180px; object-fit: contain; margin-bottom: 15px;">
        <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 8px; color: #333;">Giải tích 1</h4>
        <div class="rating" style="color: #ffc107; font-size: 0.9rem; margin-bottom: 10px;">
          ★★★★☆ <span style="color: #666; font-size: 0.8rem;">(8 nhận xét)</span>
        </div>
        <a href="/tu-sach/chi-tiet?id=2" class="btn-xem-review" style="display: block; padding: 8px 0; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: 500;">Xem Review</a>
      </div>

      <div class="card" style="border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fff; text-align: center; transition: all 0.3s ease;">
        <img src="/images/book-1.png" alt="Xác suất thống kê" style="max-width: 100%; height: 180px; object-fit: contain; margin-bottom: 15px;">
        <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 8px; color: #333;">Xác suất thống kê</h4>
        <div class="rating" style="color: #ffc107; font-size: 0.9rem; margin-bottom: 10px;">
          ★★★★★ <span style="color: #666; font-size: 0.8rem;">(15 nhận xét)</span>
        </div>
        <a href="/tu-sach/chi-tiet?id=3" class="btn-xem-review" style="display: block; padding: 8px 0; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: 500;">Xem Review</a>
      </div>

      <div class="card" style="border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fff; text-align: center; transition: all 0.3s ease;">
        <img src="/images/book-1.png" alt="Lập trình C" style="max-width: 100%; height: 180px; object-fit: contain; margin-bottom: 15px;">
        <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 8px; color: #333;">Lập trình C</h4>
        <div class="rating" style="color: #ffc107; font-size: 0.9rem; margin-bottom: 10px;">
          ★★★★☆ <span style="color: #666; font-size: 0.8rem;">(24 nhận xét)</span>
        </div>
        <a href="/tu-sach/chi-tiet?id=4" class="btn-xem-review" style="display: block; padding: 8px 0; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: 500;">Xem Review</a>
      </div>

      <div class="card" style="border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fff; text-align: center; transition: all 0.3s ease;">
        <img src="/images/book-2.png" alt="Cấu trúc dữ liệu" style="max-width: 100%; height: 180px; object-fit: contain; margin-bottom: 15px;">
        <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 8px; color: #333;">Cấu trúc dữ liệu</h4>
        <div class="rating" style="color: #ffc107; font-size: 0.9rem; margin-bottom: 10px;">
          ★★★★★ <span style="color: #666; font-size: 0.8rem;">(19 nhận xét)</span>
        </div>
        <a href="/tu-sach/chi-tiet?id=5" class="btn-xem-review" style="display: block; padding: 8px 0; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: 500;">Xem Review</a>
      </div>

      <div class="card" style="border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fff; text-align: center; transition: all 0.3s ease;">
        <img src="/images/book-2.png" alt="Hệ điều hành" style="max-width: 100%; height: 180px; object-fit: contain; margin-bottom: 15px;">
        <h4 style="font-size: 1rem; font-weight: 600; margin-bottom: 8px; color: #333;">Hệ điều hành</h4>
        <div class="rating" style="color: #ffc107; font-size: 0.9rem; margin-bottom: 10px;">
          ★★★☆☆ <span style="color: #666; font-size: 0.8rem;">(5 nhận xét)</span>
        </div>
        <a href="/tu-sach/chi-tiet?id=6" class="btn-xem-review" style="display: block; padding: 8px 0; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: 500;">Xem Review</a>
      </div>

    </div>
  </section>
</main>

<div class="modal" id="productModal"></div>

<script src="/js/script-shop.js"></script>
<script src="/js/script-home-xemchitiet.js"></script>

<?php include_once __DIR__ . '/layouts/footer.php'; ?>