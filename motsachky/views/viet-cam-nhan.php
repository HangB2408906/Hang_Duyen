<?php
// Tải hoặc cấu hình dữ liệu giả lập nếu cần thiết cho trang thêm mới
$sample_covers = [
    ["id" => 1, "title" => "Lạm Linh Nhã", "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1442152341i/26583115.jpg", "active" => true],
    ["id" => 2, "title" => "Tinh Vân Sâm", "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1595674533i/54646581.jpg", "active" => false],
    ["id" => 3, "title" => "Đất Vàng Cổ Học", "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1600755132i/865.jpg", "active" => false],
    ["id" => 4, "title" => "Vũ Trụ Thần Bí", "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1441864153i/55030.jpg", "active" => false]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mọt Sách Ký - Khai Bản Khải Sách</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0b0b0a;
            color: #d1d1c7;
        }
        .serif-title {
            font-family: 'Playfair Display', serif;
            font-style: italic;
        }
        .gold-text { color: #d4af37; }
        .gold-bg { background-color: #d4af37; }
        .gold-border { border-color: #d4af37; }
        
        /* Custom Input styles match exact dark theme */
        input[type="text"], input[type="number"], textarea, select {
            background-color: #12120f !important;
            border: 1px solid #262620 !important;
            color: #d1d1c7 !important;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #d4af37 !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-xs md:text-sm selection:bg-amber-900">

    <div class="w-full bg-[#080807] border-b border-[#1a1a17] px-6 py-2 flex justify-between items-center text-[10px] text-stone-500 uppercase tracking-widest">
        <div>
            <span class="gold-text">⚜ Triệu Dương Cổ Điển</span> 
            <span class="mx-2">|</span> Không gian tủ sách: <span class="text-stone-300 font-medium">Mọt Sách Ký (Bookworm Journals)</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500"></span>
            <span class="gold-text">Thanh Tâm Thường Trực</span>
        </div>
    </div>

    <header class="w-full bg-[#0d0d0b] border-b border-[#1f1f1b] px-8 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 gold-bg text-black font-black flex items-center justify-center rounded text-lg shadow-lg">M</div>
            <div>
                <h1 class="serif-title text-xl font-bold gold-text tracking-wide leading-none">Mọt Sách Ký</h1>
                <p class="text-[9px] uppercase tracking-[0.2em] text-stone-500 mt-0.5">Kỷ Bản Học Sách • Tinh Hoa</p>
            </div>
        </div>

        <?php $current_page = $_GET['page'] ?? 'trang-chu'; ?>

<nav class="hidden lg:flex items-center gap-6 text-xs uppercase tracking-wider font-medium text-stone-400">

```
<a href="index.php?page=trang-chu"
   class="flex items-center gap-1.5 <?= $current_page == 'trang-chu' ? 'gold-text border-b-2 gold-border pb-4 pt-4 -mb-4' : 'hover:text-stone-200 transition'; ?>">
    <span>🏠</span> TRANG CHỦ
</a>

<a href="index.php?page=tu-sach"
   class="flex items-center gap-1.5 <?= $current_page == 'tu-sach' ? 'gold-text border-b-2 gold-border pb-4 pt-4 -mb-4' : 'hover:text-stone-200 transition'; ?>">
    <span>📖</span> TỦ KỲ SÁCH
</a>

<a href="index.php?page=viet-cam-nhan"
   class="flex items-center gap-1.5 <?= $current_page == 'viet-cam-nhan' ? 'gold-text border-b-2 gold-border pb-4 pt-4 -mb-4' : 'hover:text-stone-200 transition'; ?>">
    <span>⨁</span> THÊM KHẢI KỲ
</a>

<a href="index.php?page=luu-nhat-ky"
   class="flex items-center gap-1.5 <?= $current_page == 'luu-nhat-ky' ? 'gold-text border-b-2 gold-border pb-4 pt-4 -mb-4' : 'hover:text-stone-200 transition'; ?>">
    <span>📋</span> NHẬT KÝ ĐỌC
</a>

<a href="index.php?page=gioi-thieu"
   class="flex items-center gap-1.5 <?= $current_page == 'gioi-thieu' ? 'gold-text border-b-2 gold-border pb-4 pt-4 -mb-4' : 'hover:text-stone-200 transition'; ?>">
    <span>ⓘ</span> GIỚI THIỆU
</a>

<a href="index.php?page=ho-so"
   class="flex items-center gap-1.5 <?= $current_page == 'ho-so' ? 'gold-text border-b-2 gold-border pb-4 pt-4 -mb-4' : 'hover:text-stone-200 transition'; ?>">
    <span>👤</span> HỒ SƠ MỌT
</a>
```

</nav>


        <div class="flex items-center gap-3">
            <button class="border border-amber-500/30 hover:border-amber-500 text-amber-500/80 hover:text-amber-400 px-3 py-1.5 rounded text-[11px] font-medium tracking-wide transition flex items-center gap-1 bg-amber-950/10">
                <span>📥</span> MỞ & TẢI FILE HTML
            </button>
            <div class="bg-[#141411] border border-[#262621] px-3 py-1.5 rounded flex items-center gap-2 text-[11px]">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span class="text-stone-400">BÀN TRIỆU DƯƠNG</span>
            </div>
        </div>
    </header>

    <main class="max-w-[1400px] w-full mx-auto p-6 space-y-6 flex-grow">
        
        <div class="border-b border-[#1f1f1b] pb-4">
            <h2 class="serif-title text-2xl font-medium gold-text">Khai Bản Khải Sách</h2>
            <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-1">CHÉP TAY BỔ SUNG TÁC PHẨM MỚI VÀO THƯ LÂM TÀNG THƯ ĐỘC BẢN CỦA BẠN</p>
        </div>

        <form action="" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <div class="lg:col-span-2 space-y-5">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">TÊN TÁC PHẨM <span class="text-red-500">*</span></label>
                        <input type="text" required placeholder="Ví dụ: Đắc Nhân Tâm..." class="w-full text-xs px-3 py-2.5 rounded">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">TÁC GIẢ <span class="text-red-500">*</span></label>
                        <input type="text" required placeholder="Ví dụ: Dale Carnegie..." class="w-full text-xs px-3 py-2.5 rounded">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">GIỚI THIỆU VẮN TẮT TÁC PHẨM</label>
                    <textarea rows="4" placeholder="Vài dòng tóm tắt thông tin cuốn sách, bối cảnh ra đời..." class="w-full text-xs px-3 py-2.5 rounded resize-none"></textarea>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">CẢM NHẬN VÀ ĐÁNH GIÁ BAN ĐẦU</label>
                    <textarea rows="4" placeholder="Điểm ấn tượng nhất, động cơ hay lý do bạn bắt đầu tìm đọc cuốn sách này..." class="w-full text-xs px-3 py-2.5 rounded resize-none"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">CHỌN CHỦ ĐỀ</label>
                        <select class="w-full text-xs px-3 py-2.5 rounded cursor-pointer appearance-none">
                            <option>Tâm lý & Kỹ năng</option>
                            <option>Lịch sử & Triết học</option>
                            <option>Khoa học & Vũ trụ</option>
                            <option>Tiểu thuyết & Văn học</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">TÌNH TRẠNG KHỞI ĐỌC</label>
                        <select class="w-full text-xs px-3 py-2.5 rounded cursor-pointer appearance-none">
                            <option>Đang tiến trình đọc</option>
                            <option>Đã hoàn thành xong</option>
                            <option>Danh mục sách chờ đọc</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">TỔNG SỐ TRANG</label>
                        <input type="number" value="300" class="w-full text-xs px-3 py-2.5 rounded">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">SỐ TRANG ĐÃ ĐỌC</label>
                        <input type="number" value="0" class="w-full text-xs px-3 py-2.5 rounded">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-400 uppercase tracking-wider font-semibold">THẨM ĐỊNH (SAO)</label>
                        <div class="flex gap-1 text-amber-500 text-lg py-1.5">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="space-y-5">
                
                <div class="bg-[#12120f] border border-[#1f1f1a] p-4 rounded-lg space-y-4">
                    <h3 class="serif-title text-sm font-medium gold-text">Bìa Sách Độc Bản</h3>
                    
                    <div class="space-y-2">
                        <span class="text-[10px] text-stone-500 uppercase tracking-wider">CHỌN TỪ MẪU CÓ SẴN</span>
                        <div class="grid grid-cols-2 gap-2">
                            <?php foreach ($sample_covers as $cover): ?>
                            <div class="border <?= $cover['active'] ? 'gold-border bg-amber-950/10' : 'border-[#262620]' ?> p-2 rounded flex flex-col items-center justify-center text-center cursor-pointer hover:border-amber-500/50 transition">
                                <img src="<?= $cover['image'] ?>" alt="Cover option" class="w-10 h-14 object-cover rounded shadow mb-1.5">
                                <span class="text-[10px] text-stone-400 italic"><?= $cover['title'] ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-[#1f1f1a]">
                        <div class="flex justify-between items-center text-[10px]">
                            <span class="text-stone-500 uppercase tracking-wider">HOẶC TẢI ẢNH TỪ THIẾT BỊ</span>
                            <span class="bg-amber-950/60 text-amber-400 px-1 py-0.5 rounded text-[8px] font-bold tracking-wide border border-amber-900">NÂNG CAO</span>
                        </div>
                        <div class="border border-dashed border-[#33332b] bg-[#161613] rounded-lg p-6 text-center flex flex-col items-center justify-center cursor-pointer hover:bg-[#1c1c18] transition">
                            <span class="text-lg text-stone-500 mb-1">📤</span>
                            <p class="text-xs text-stone-300 font-medium">Chọn hoặc Kéo ảnh thả vào</p>
                            <p class="text-[9px] text-stone-500 mt-0.5">JPEG, PNG, WEBP tỷ lệ bìa</p>
                        </div>
                    </div>
                </div>

                <div class="bg-[#12120f] border border-[#1f1f1a] p-4 rounded-lg space-y-3.5">
                    <div class="flex items-center gap-2 text-stone-400 font-semibold uppercase tracking-wider text-xs">
                        <span>🛡️</span> MÔ HÌNH PHÒNG VỆ AN NINH
                    </div>
                    
                    <div class="space-y-3 text-[11px] text-stone-400 leading-relaxed">
                        <div class="flex items-start gap-2">
                            <span class="bg-amber-950/60 border border-amber-900 text-amber-400 text-[9px] px-1 rounded font-mono font-bold mt-0.5">XSS</span>
                            <p>Mã HTML lạ chèn vào tên sách/tác giả được React mã hóa thành Text-Nodes an toàn trước bối cảnh hiển thị.</p>
                        </div>
                        <div class="flex items-start gap-2 border-t border-[#1f1f1a] pt-2">
                            <span class="bg-amber-950/60 border border-amber-900 text-amber-400 text-[9px] px-1 rounded font-mono font-bold mt-0.5">SQLi</span>
                            <p>Các chuỗi bẫy nháy đơn <code class="text-stone-200 font-mono">' OR '1'='1</code> sẽ được cô lập trong tham số giữ chỗ Parametrized của PDO.</p>
                        </div>
                        <div class="flex items-start gap-2 border-t border-[#1f1f1a] pt-2">
                            <span class="bg-amber-950/60 border border-amber-900 text-amber-400 text-[9px] px-1 rounded font-mono font-bold mt-0.5">CSRF</span>
                            <p class="font-mono text-stone-500">token = mstk_2026_csrf_prod_key2</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full gold-bg hover:bg-amber-500 text-black font-bold py-3 rounded-lg text-xs tracking-widest uppercase transition shadow-lg shadow-amber-500/10 flex items-center justify-center gap-2">
                    <span>✨</span> LIÊN KẾT SÁCH VÀO CSDL
                </button>

            </div>

        </form>
    </main>

    <footer class="w-full bg-[#080807] border-t border-[#1a1a17] px-8 py-4 mt-12 flex flex-col sm:flex-row justify-between items-center text-[10px] text-stone-600 tracking-wider gap-2">
        <div>© 2026 MỌT SÁCH KÝ — LƯU GIỮ TINH HOA TRI THỨC VÀ CẢM NGHIỆM TÂM CAN TAO NHÃ</div>
        <div class="flex items-center gap-4">
            <div>HỌC GIẢ: <span class="text-stone-400 font-medium">THU HẰNG & MINH ĐĂNG</span></div>
            <div>CHẾ ĐỘ: <span class="gold-text font-medium uppercase">TÀNG THƯ KINH ĐIỂN</span></div>
        </div>
    </footer>

</body>
</html>