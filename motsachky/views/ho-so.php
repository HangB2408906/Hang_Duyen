<?php
// Cấu hình dữ liệu giả lập hệ thống Huy chương đạt được từ hình ảnh
$badges = [
    [
        "icon" => "📖",
        "title" => "Mọt Sách Tập Sự",
        "desc" => "Thêm ít nhất 3 cuốn sách vào tủ ký họa thành công.",
        "req" => "YÊU CẦU: SỞ HỮU >= 3 ĐẦU SÁCH"
    ],
    [
        "icon" => "🎯",
        "title" => "Học Giả Bách Khoa",
        "desc" => "Thêm sách thuộc ít nhất 3 chủ đề thể loại khác nhau.",
        "req" => "YÊU CẦU: SỞ HỮU >= 3 THỂ LOẠI"
    ],
    [
        "icon" => "⏱️",
        "title" => "Kẻ Trộm Thời Gian",
        "desc" => "Ghi chép nhật ký hành trình đọc sách tích lũy trên 120...",
        "req" => "YÊU CẦU: TÍCH LŨY >= 120 PHÚT ĐỌC"
    ],
    [
        "icon" => "🏅",
        "title" => "Kiên Trì Đoạt Chí",
        "desc" => "Đọc trọn vẹn và đánh dấu hoàn thành 3 cuốn sách.",
        "req" => "YÊU CẦU: HOÀN THÀNH >= 3 SÁCH"
    ],
    [
        "icon" => "🔖",
        "title" => "Khơi Thông Bể Khổ",
        "desc" => "Viết ít nhất 5 dòng cảm hứng nổi bật trong thư việ...",
        "req" => "YÊU CẦU: CÓ >= 5 CÂU TRÍCH DẪN YÊU THÍCH"
    ],
    [
        "icon" => "🛡️",
        "title" => "Kỹ Sư An Toàn",
        "desc" => "Thử nghiệm cơ chế ngăn chặn tấn công XSS hoặc...",
        "req" => "YÊU CẦU: CHỌC PHÁ LAB BẢO MẬT HỆ THỐNG"
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mọt Sách Ký - Hồ Sơ Mọt</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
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
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-xs md:text-sm selection:bg-amber-900">

    <!-- TOP MINI BAR -->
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

    <!-- MAIN HEADER NAV -->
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

    <!-- MAIN CONTENT CONTAINER -->
    <main class="max-w-[1400px] w-full mx-auto p-6 space-y-6 flex-grow">
        
        <!-- BIOGRAPHY HEADER BLOCK -->
        <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex items-center gap-5">
                <!-- Avatar block box placeholder -->
                <div class="w-16 h-16 gold-bg text-[#0b0b0a] font-serif font-semibold text-2xl flex items-center justify-center rounded shadow-inner">
                    B
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <h2 class="serif-title text-xl font-medium gold-text">Nguyễn Lâm Duyên Hằng</h2>
                        <span class="text-[9px] text-stone-500 uppercase tracking-widest cursor-pointer hover:text-amber-400 transition">[SỬA ĐỔI]</span>
                    </div>
                    <p class="text-xs text-stone-400 font-light">CNTT K50 // ĐH Cần Thơ</p>
                    <div class="flex items-center gap-4 text-[11px] text-stone-500 pt-1">
                        <span class="flex items-center gap-1">📚 Tác tuyển sở hữu: <strong class="text-stone-300 font-medium">6 quyển</strong></span>
                        <span class="flex items-center gap-1">⏱️ Học trì tích lũy: <strong class="text-stone-300 font-medium">185 phút</strong></span>
                    </div>
                </div>
            </div>

            <button type="button" class="gold-bg hover:bg-amber-500 text-black font-bold px-4 py-2.5 rounded text-xs tracking-wider uppercase transition flex items-center gap-2 shadow-lg shadow-amber-500/5">
                <span>📥</span> SAO LƯU TỦ SÁCH (JSON)
            </button>
        </div>

        <!-- TWO COLUMNS ROW WORKSPACE -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <!-- LEFT COLUMN: YEAR GOAL METRIC -->
            <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg space-y-5">
                <div class="flex justify-between items-center border-b border-[#1f1f1a] pb-2.5">
                    <div class="flex items-center gap-1.5 font-medium uppercase tracking-wider text-xs text-stone-300">
                        <span>🎯</span> MỤC TIÊU NĂM
                    </div>
                    <button class="text-[10px] text-stone-500 hover:text-amber-400 uppercase tracking-wider font-semibold">ĐẶT LẠI</button>
                </div>

                <div class="text-center py-4 space-y-4">
                    <!-- Progress Percentage big font text -->
                    <div class="serif-title text-5xl font-light tracking-wide text-amber-400">
                        25%
                    </div>
                    <p class="text-stone-300 px-4 leading-relaxed font-light text-xs md:text-sm">
                        Đã hoàn thành <strong class="gold-text">3</strong> tác phẩm trong tổng niên giám chỉ tiêu <strong class="gold-text">12</strong> quyển của năm nay!
                    </p>
                    
                    <!-- Progress Bar Component -->
                    <div class="w-full bg-[#1c1c17] rounded-full h-2 overflow-hidden border border-[#262620] mt-2">
                        <div class="gold-bg h-full rounded-full" style="width: 25%"></div>
                    </div>
                    
                    <p class="text-[10px] text-stone-500 italic pt-2">
                        Bạn cần vượt qua thêm 9 tuyển thư để chạm tới vạch hoàn thành!
                    </p>
                </div>
            </div>

            <!-- RIGHT COLUMN: GRID OF BADGES -->
            <div class="lg:col-span-2 bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg space-y-4">
                <div class="flex justify-between items-center border-b border-[#1f1f1a] pb-2.5 mb-2">
                    <div class="flex items-center gap-1.5 font-medium uppercase tracking-wider text-xs text-stone-300">
                        <span>🏅</span> HUY CHƯƠNG ĐẠT ĐƯỢC
                    </div>
                    <span class="text-[9px] text-stone-600 tracking-widest font-mono uppercase">BẢN GHI DANH VỌNG</span>
                </div>

                <!-- 2-Column Grid Layout for Badges -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <?php foreach ($badges as $badge): ?>
                    <div class="bg-[#171714] border border-[#262620] p-4 rounded-lg flex items-start gap-3.5 hover:border-amber-500/20 transition relative">
                        
                        <!-- Checkmark badge status indicator -->
                        <span class="absolute top-4 right-4 text-amber-500 text-xs bg-amber-950/50 w-4 h-4 rounded-full flex items-center justify-center border border-amber-900/50 font-sans">
                            ✓
                        </span>

                        <!-- Badge Custom Art Box -->
                        <div class="w-12 h-12 rounded-lg bg-[#12120f] border border-[#33332b] flex items-center justify-center text-lg shadow-inner shrink-0 text-amber-500/80">
                            <?= $badge['icon'] ?>
                        </div>

                        <!-- Badge Metadata information and Requirement tags -->
                        <div class="space-y-1 pr-4">
                            <h4 class="font-bold text-stone-200 serif-title tracking-wide text-xs md:text-sm">
                                <?= $badge['title'] ?>
                            </h4>
                            <p class="text-stone-400 text-[11px] font-light leading-relaxed">
                                <?= $badge['desc'] ?>
                            </p>
                            <div class="text-[9px] text-stone-500 font-mono tracking-tighter pt-0.5">
                                <?= $badge['req'] ?>
                            </div>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER SYSTEM -->
    <footer class="w-full bg-[#080807] border-t border-[#1a1a17] px-8 py-4 mt-12 flex flex-col sm:flex-row justify-between items-center text-[10px] text-stone-600 tracking-wider gap-2">
        <div>© 2026 MỌT SÁCH KÝ — LƯU GIỮ TINH HOA TRI THỨC VÀ CẢM NGHIỆM TÂM CAN TAO NHÃ</div>
        <div class="flex items-center gap-4">
            <div>HỌC GIẢ: <span class="text-stone-400 font-medium">THU HẰNG & MINH ĐĂNG</span></div>
            <div>CHẾ ĐỘ: <span class="gold-text font-medium uppercase">TÀNG THƯ KINH ĐIỂN</span></div>
        </div>
    </footer>

</body>
</html>