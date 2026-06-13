<?php
// Dữ liệu giả lập mảng danh sách sách để hiển thị động lên giao diện giống hệt hình ảnh
$books = [
    [
        "title" => "Đắc Nhân Tâm",
        "author" => "Dale Carnegie",
        "genre" => "Tâm lý & Kỹ năng",
        "genre_color" => "bg-purple-950/60 text-purple-400 border-purple-900",
        "status" => "Đã đọc xong",
        "status_color" => "bg-emerald-950/60 text-emerald-400 border-emerald-900",
        "current_page" => 320,
        "total_page" => 320,
        "progress" => 100,
        "rating" => "5.0",
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1442152341i/26583115.jpg"
    ],
    [
        "title" => "Lược Sử Loài Người (Sapiens)",
        "author" => "Yuval Noah Harari",
        "genre" => "Lịch sử & Triết học",
        "genre_color" => "bg-amber-950/60 text-amber-400 border-amber-900",
        "status" => "Đang đọc: 55%",
        "status_color" => "bg-yellow-950/60 text-yellow-400 border-yellow-900",
        "current_page" => 310,
        "total_page" => 560,
        "progress" => 55,
        "rating" => "5.0",
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1595674533i/54646581.jpg"
    ],
    [
        "title" => "Nhà Giả Kim",
        "author" => "Paulo Coelho",
        "genre" => "Tiểu thuyết & Văn học",
        "genre_color" => "bg-pink-950/60 text-pink-400 border-pink-900",
        "status" => "Đã đọc xong",
        "status_color" => "bg-emerald-950/60 text-emerald-400 border-emerald-900",
        "current_page" => 220,
        "total_page" => 220,
        "progress" => 100,
        "rating" => "4.8",
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1600755132i/865.jpg"
    ],
    [
        "title" => "Vũ Trụ (Cosmos)",
        "author" => "Carl Sagan",
        "genre" => "Khoa học & Vũ trụ",
        "genre_color" => "bg-cyan-950/60 text-cyan-400 border-cyan-900",
        "status" => "Đang đọc: 25%",
        "status_color" => "bg-yellow-950/60 text-yellow-400 border-yellow-900",
        "current_page" => 120,
        "total_page" => 480,
        "progress" => 25,
        "rating" => "5.0",
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1441864153i/55030.jpg"
    ],
    [
        "title" => "Nghĩ Giàu Và Làm Giàu",
        "author" => "Napoleon Hill",
        "genre" => "Kinh tế & Đầu tư",
        "genre_color" => "bg-olive-950/60 text-olive-400 border-olive-900",
        "status" => "Ước đọc (Chờ)",
        "status_color" => "bg-stone-800 text-stone-400 border-stone-700",
        "current_page" => 0,
        "total_page" => 380, // Giả định số trang
        "progress" => 0,
        "rating" => "4.0",
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1632360214i/1052.jpg",
        "placeholder_text" => "Nhấn để khởi đọc hoặc ghi chú lịch trình"
    ],
    [
        "title" => "Tuổi Trẻ Đáng Giá Bao Nhiêu?",
        "author" => "Rosie Nguyễn",
        "genre" => "Tâm lý & Kỹ năng",
        "genre_color" => "bg-purple-950/60 text-purple-400 border-purple-900",
        "status" => "Đã đọc xong",
        "status_color" => "bg-emerald-950/60 text-emerald-400 border-emerald-900",
        "current_page" => 285,
        "total_page" => 285,
        "progress" => 100,
        "rating" => "5.0",
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1476884635i/32681530.jpg"
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mọt Sách Ký - Tủ Kỳ Bản Sách</title>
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

        .gold-text {
            color: #d4af37;
        }

        .gold-bg {
            background-color: #d4af37;
        }

        .gold-border {
            border-color: #d4af37;
        }

        /* Tùy chỉnh input select giống phong cách tối mờ của UI gốc */
        select,
        input {
            background-color: #161613 !important;
            border-color: #2b2b24 !important;
        }

        select:focus,
        input:focus {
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

        <div class="flex justify-between items-end border-b border-[#1f1f1b] pb-4">
            <div>
                <h2 class="serif-title text-2xl font-medium gold-text">Tủ Kỳ Bản Sách</h2>
                <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-1">DANH MỤC TÀNG THƯ BIỆT BỘ, GHI CHÚ CẢM XÚC TRI THỨC ĐỘC BẢN CỦA BẠN</p>
            </div>
            <button class="gold-bg hover:bg-amber-500 text-black font-semibold px-4 py-2 rounded text-xs tracking-wider uppercase transition flex items-center gap-2">
                <span>⨁</span> KHAI KỲ SÁCH MỚI
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">

            <aside class="bg-[#12120f] border border-[#1f1f1a] p-5 rounded-lg space-y-5">
                <div class="flex items-center gap-2 border-b border-[#262620] pb-3 text-amber-500/90 font-medium uppercase tracking-wider text-xs">
                    <span>⏳</span> SÀNG LỌC BẢN THƯ
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] text-stone-500 uppercase tracking-wider">TRA CỨU TÊN SÁCH, TÁC GIẢ</label>
                    <div class="relative">
                        <input type="text" placeholder="Nhập từ cần tìm..." class="w-full text-xs text-stone-300 px-3 py-2 rounded border bg-[#161613]">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] text-stone-500 uppercase tracking-wider">CHỦ ĐỀ THỂ LOẠI</label>
                    <select class="w-full text-xs text-stone-300 px-3 py-2 rounded border bg-[#161613] appearance-none cursor-pointer">
                        <option>Tất cả thể loại</option>
                        <option>Tâm lý & Kỹ năng</option>
                        <option>Lịch sử & Triết học</option>
                        <option>Khoa học & Vũ trụ</option>
                        <option>Tiểu thuyết & Văn học</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] text-stone-500 uppercase tracking-wider">TÌNH TRẠNG ĐỌC</label>
                    <div class="bg-[#1a1a15] rounded border border-[#2d2d24] overflow-hidden">
                        <div class="px-3 py-2 text-amber-400 font-medium bg-amber-950/20 text-xs">Tất cả tình trạng</div>
                        <div class="px-3 py-2 text-stone-400 hover:text-stone-200 cursor-pointer text-xs flex justify-between items-center border-t border-[#262620]">
                            <span>Đang đọc 📖</span>
                        </div>
                        <div class="px-3 py-2 text-stone-400 hover:text-stone-200 cursor-pointer text-xs flex justify-between items-center border-t border-[#262620]">
                            <span>Đã hoàn thành 🏆</span>
                        </div>
                        <div class="px-3 py-2 text-stone-400 hover:text-stone-200 cursor-pointer text-xs flex justify-between items-center border-t border-[#262620]">
                            <span>Danh mục chờ 🌟</span>
                        </div>
                    </div>
                </div>

                <div class="text-[10px] text-stone-600 uppercase text-center pt-2 border-t border-[#262620]">
                    Tìm thấy 6 / tổng 6 tác phẩm
                </div>
            </aside>

            <section class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                <?php foreach ($books as $book): ?>
                    <div class="bg-[#12120f] border border-[#1f1f1a] rounded-lg p-4 flex flex-col justify-between space-y-4 hover:border-amber-500/30 transition relative group">

                        <button class="absolute top-3 right-3 text-stone-600 hover:text-red-400 opacity-60 hover:opacity-100 transition text-xs">
                            🗑
                        </button>

                        <div class="flex gap-3 items-start">
                            <div class="relative w-16 h-24 flex-shrink-0 bg-stone-900 border border-stone-800 rounded overflow-hidden">
                                <img src="<?= $book['image'] ?>" alt="Cover" class="w-full h-full object-cover">
                                <div class="absolute bottom-1 right-1 bg-black/80 text-[8px] text-amber-400 font-bold px-1 py-0.5 rounded flex items-center gap-0.5 border border-amber-500/20">
                                    <span>★</span><?= $book['rating'] ?>
                                </div>
                            </div>

                            <div class="flex-grow space-y-1.5">
                                <span class="inline-block border text-[8px] px-1.5 py-0.5 rounded font-medium uppercase tracking-wider <?= $book['genre_color'] ?>">
                                    <?= $book['genre'] ?>
                                </span>
                                <h3 class="font-semibold text-stone-200 text-xs md:text-sm leading-tight line-clamp-1 group-hover:text-amber-400 transition">
                                    <?= $book['title'] ?>
                                </h3>
                                <p class="text-[11px] text-stone-500 italic leading-none"><?= $book['author'] ?></p>

                                <div class="pt-1">
                                    <span class="inline-block border text-[9px] px-2 py-0.5 rounded-full font-medium <?= $book['status_color'] ?>">
                                        <?= $book['status'] ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5 pt-2 border-t border-[#1f1f1a]">
                            <?php if (isset($book['placeholder_text'])): ?>
                                <p class="text-[10px] text-stone-600 italic text-center py-1"><?= $book['placeholder_text'] ?></p>
                            <?php else: ?>
                                <div class="flex justify-between items-center text-[10px] text-stone-500">
                                    <span><?= $book['current_page'] ?> / <?= $book['total_page'] ?> trang</span>
                                    <span class="font-medium text-stone-400"><?= $book['progress'] ?>%</span>
                                </div>
                                <div class="w-full bg-[#1e1e1a] h-1 rounded-full overflow-hidden">
                                    <div class="gold-bg h-full" style="width: <?= $book['progress'] ?>%;"></div>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            </section>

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