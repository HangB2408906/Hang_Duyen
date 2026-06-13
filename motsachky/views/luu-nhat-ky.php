<?php
// Dữ liệu giả lập danh sách nhật ký đọc sách hiển thị trên trục Timeline bên phải
$logs = [
    [
        "chapters" => "Chương 1 & 2",
        "title" => "Đắc Nhân Tâm",
        "date" => "2026-04-12",
        "duration" => 45,
        "content" => "Đọc xong phần đầu về nghệ thuật ứng xử cơ bản. Hãy khen ngợi người khác một cách chân thành thay vì chỉ trích vô cớ."
    ],
    [
        "chapters" => "Chương 3 & 4",
        "title" => "Lược Sử Loài Người (Sapiens)",
        "date" => "2026-05-02",
        "duration" => 60,
        "content" => "Phân tích về cuộc cách mạng nhận thức. Khả năng ngôn ngữ tinh vi giúp người Sapiens xây dựng các niềm tin chung như tiền bạc, vương quốc và tôn giáo để tổ chức cộng đồng lớn."
    ],
    [
        "chapters" => "Chương 1",
        "title" => "Vũ Trụ (Cosmos)",
        "date" => "2026-05-25",
        "duration" => 30,
        "content" => "Khám phá chương về thư viện vĩ đại Alexandria. Thật ngỡ ngàng khi nhân loại từng sở hữu nền tri thức cổ đại tuyệt vời như thế trước khi bị đốt rụi."
    ],
    [
        "chapters" => "Chương 5",
        "title" => "Lược Sử Loài Người (Sapiens)",
        "date" => "2026-06-10",
        "duration" => 50,
        "content" => "Chương về Cách mạng nông nghiệp. Động vật bị mang ra thuần hóa nhưng thực ra nông nghiệp lại trói buộc con người vào một mảnh đất và những mùa màng bấp bênh."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mọt Sách Ký - Nhật Ký Học Thư</title>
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
        
        /* Đồng bộ ô nhập liệu giống hệt ảnh mẫu */
        input[type="text"], input[type="number"], input[type="date"], textarea, select {
            background-color: #12120f !important;
            border: 1px solid #262620 !important;
            color: #d1d1c7 !important;
        }
        input:focus, textarea:focus, select:focus, input[type="date"]:focus {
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
            <h2 class="serif-title text-2xl font-medium gold-text">Nhật Ký Học Thư</h2>
            <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-1">KHÔNG GIAN ĐONG ĐẾM THỜI GIỜ ĐỌC TẬP TRUNG, GHI CHÉP TÓM TẮT CHƯƠNG SÁCH VÀ BỒI DƯỠNG Ý TƯỞNG HỌC THUẬT.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <div class="space-y-6">
                
                <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg text-center space-y-5">
                    <div class="inline-flex items-center gap-1.5 bg-amber-950/40 border border-amber-900/50 px-3 py-1 rounded text-amber-400 font-medium text-[10px] tracking-wider uppercase">
                        <span>⏱️</span> PHIÊN ĐỌC ĐỒNG
                    </div>
                    
                    <div class="text-6xl font-light tracking-widest text-amber-400 serif-title py-2">
                        25:00
                    </div>

                    <div class="flex justify-center gap-2 text-[11px]">
                        <button class="bg-[#1a1a15] text-amber-400/90 border gold-border px-3 py-1.5 rounded font-medium">25P Đọc Sách</button>
                        <button class="bg-[#12120f] text-stone-400 border border-[#262620] px-3 py-1.5 rounded hover:text-stone-200 transition">45P Nghiên Cứu Deep</button>
                        <button class="bg-[#12120f] text-stone-400 border border-[#262620] px-3 py-1.5 rounded hover:text-stone-200 transition">Giải lao 5P</button>
                    </div>

                    <div class="flex justify-center items-center gap-4 pt-2">
                        <button class="w-12 h-12 rounded-full gold-bg hover:bg-amber-500 text-black flex items-center justify-center text-lg font-bold shadow-lg shadow-amber-500/10 transition">
                            ▶
                        </button>
                        <button class="w-9 h-9 rounded-full bg-[#1c1c18] border border-[#33332b] text-stone-400 hover:text-stone-200 flex items-center justify-center text-sm transition">
                            ⟲
                        </button>
                    </div>
                </div>

                <form action="" method="POST" class="bg-[#12120f] border border-[#1f1f1a] p-5 rounded-lg space-y-4">
                    <div class="flex items-center gap-2 border-b border-[#262620] pb-2.5 text-amber-500/90 font-medium uppercase tracking-wider text-xs">
                        <span>✍️</span> NHẬT KÝ HỌC THƯ
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-500 uppercase tracking-wider font-semibold">SÁCH ĐANG TÀNG TUYỂN</label>
                        <select class="w-full text-xs px-3 py-2.5 rounded cursor-pointer appearance-none">
                            <option>Lược Sử Loài Người (Sapiens)</option>
                            <option>Đắc Nhân Tâm</option>
                            <option>Vũ Trụ (Cosmos)</option>
                            <option>Nhà Giả Kim</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-500 uppercase tracking-wider font-semibold">TÊN CHƯƠNG / ĐOẠN TRÍCH LƯỢC</label>
                        <input type="text" placeholder="Ví dụ: Chương 1, mục 2.5..." class="w-full text-xs px-3 py-2.5 rounded">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[10px] text-stone-500 uppercase tracking-wider font-semibold">THỜI LƯỢNG (PHÚT)</label>
                            <input type="number" value="30" class="w-full text-xs px-3 py-2.5 rounded">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] text-stone-500 uppercase tracking-wider font-semibold">NGÀY THỰC CHÉP</label>
                            <input type="date" value="2026-06-13" class="w-full text-xs px-3 py-2.5 rounded">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] text-stone-500 uppercase tracking-wider font-semibold">GHI CHÚ TINH THẦN HỌC THOẠI</label>
                        <textarea rows="4" placeholder="Hôm nay bạn bộc lộ ý niệm tri thức gì? Trải lòng cảm ngộ chương sách này..." class="w-full text-xs px-3 py-2.5 rounded resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full gold-bg hover:bg-amber-500 text-black font-bold py-2.5 rounded text-xs tracking-wider uppercase transition flex items-center justify-center gap-1.5">
                        <span>⨁</span> THÊM BIÊN CHÉP NHẬT KÝ
                    </button>
                </form>

            </div>

            <div class="lg:col-span-2 bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg flex flex-col justify-between">
                <div class="flex justify-between items-center border-b border-[#1f1f1a] pb-3 mb-6">
                    <div>
                        <h3 class="serif-title text-base font-medium gold-text">Niên Giám Trực Bản Đọc</h3>
                        <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-0.5">DANH SÁCH LỊCH TRÌNH QUÁ KHỨ</p>
                    </div>
                    <span class="text-[10px] bg-amber-950/40 border border-amber-900 text-amber-400 px-2 py-0.5 rounded font-medium">TÍCH LŨY: 4 MỐC</span>
                </div>

                <div class="relative border-l border-[#262620] ml-3 pl-6 space-y-6">
                    <?php foreach ($logs as $log): ?>
                    <div class="relative group">
                        
                        <div class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full bg-[#12120f] border-2 border-amber-500 flex items-center justify-center group-hover:bg-amber-400 transition">
                            <div class="w-1 h-1 rounded-full bg-black"></div>
                        </div>

                        <div class="bg-[#171714] border border-[#262620] p-4 rounded-lg space-y-2 relative hover:border-amber-500/20 transition">
                            
                            <button class="absolute top-4 right-4 text-stone-600 hover:text-red-400 opacity-60 hover:opacity-100 transition text-xs">
                                🗑
                            </button>

                            <div class="flex flex-wrap gap-2 items-center text-[10px]">
                                <span class="bg-amber-950/60 border border-amber-900 text-amber-400 px-1.5 py-0.5 rounded font-mono font-medium">
                                    <?= $log['chapters'] ?>
                                </span>
                                <h4 class="font-bold text-stone-200 text-xs md:text-sm serif-title">
                                    <?= $log['title'] ?>
                                </h4>
                            </div>

                            <div class="flex items-center gap-3 text-[10px] text-stone-500">
                                <span class="flex items-center gap-1">📅 <?= $log['date'] ?></span>
                                <span class="flex items-center gap-1">⏱️ <?= $log['duration'] ?> phút</span>
                            </div>

                            <p class="text-stone-400 text-xs italic font-light leading-relaxed pt-1">
                                “<?= $log['content'] ?>”
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>

        </div>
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