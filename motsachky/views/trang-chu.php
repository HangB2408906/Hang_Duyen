<?php
// Giả lập dữ liệu động để hiển thị lên giao diện giống hệt hình ảnh
$current_books = [
    [
        "title" => "Lược Sử Loài Người (Sapiens)",
        "author" => "Yuval Noah Harari",
        "current_page" => 310,
        "total_page" => 560,
        "progress" => 55,
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1595674533i/54646581.jpg"
    ],
    [
        "title" => "Vũ Trụ (Cosmos)",
        "author" => "Carl Sagan",
        "current_page" => 120,
        "total_page" => 480,
        "progress" => 25,
        "image" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1441864153i/55030.jpg"
    ]
];

$genres = [
    ["name" => "Tâm lý & Kỹ năng", "count" => 2, "color" => "#9333ea"], // Tím
    ["name" => "Khoa học & Vũ trụ", "count" => 1, "color" => "#10b981"], // Xanh lá
    ["name" => "Lịch sử & Triết học", "count" => 1, "color" => "#f59e0b"], // Vàng
    ["name" => "Tiểu thuyết & Văn học", "count" => 1, "color" => "#ec4899"], // Hồng
    ["name" => "Thể loại khác", "count" => 1, "color" => "#0ea5e9"]  // Xanh dương
];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mọt Sách Ký - Không Gian Tủ Sách</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* Tùy chỉnh thanh cuộn */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #222;
            border-radius: 4px;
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
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
            <span class="gold-text">Thanh Tâm Thường Trực</span>
        </div>
    </div>

    <header class="w-full bg-[#0d0d0b] border-b border-[#1f1f1b] px-8 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 gold-bg text-black font-black flex items-center justify-center rounded text-lg shadow-lg shadow-amber-900/20">M</div>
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

        <div class="relative w-full bg-[#12120f] border border-[#22221c] rounded-lg p-8 overflow-hidden min-h-[260px] flex flex-col justify-between shadow-2xl">
            <div class="absolute right-0 bottom-0 top-0 w-1/3 opacity-20 pointer-events-none">
                <svg class="w-full h-full" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M200 200C150 150 100 120 100 50C100 -20 50 0 0 0" stroke="#d4af37" stroke-width="2" stroke-dasharray="4 4" />
                    <circle cx="100" cy="50" r="6" fill="#d4af37" />
                </svg>
            </div>

            <div class="space-y-4 max-w-2xl">
                <p class="text-[10px] uppercase tracking-[0.3em] gold-text font-semibold">TÁC PHẨM CỦA THÁNG & CHÀO MỪNG ĐỌC GIẢ</p>
                <h2 class="serif-title text-4xl md:text-5xl text-stone-100 font-medium tracking-wide">Khai Phòng Tàng Thư</h2>
                <p class="text-stone-400 italic text-sm font-light leading-relaxed">
                    “Sách là chiếc tàu thám hiểm của những tâm hồn khao khát tri thức. Một bản đồ dẫn lối cho tâm hồn hiếu học người đọc.” Hôm nay bạn có những ý niệm tâm đắc nào cần ghi khắc?
                </p>
            </div>

            <div class="flex items-center gap-4 mt-6">
                <button class="gold-bg hover:bg-amber-500 text-black font-semibold px-5 py-2.5 rounded text-xs tracking-wider uppercase transition shadow-lg shadow-amber-500/10">
                    GHI THÊM SÁCH MỚI
                </button>
                <button class="border border-amber-500/40 hover:border-amber-500 text-amber-400 px-5 py-2.5 rounded text-xs tracking-wider uppercase transition bg-amber-950/10">
                    KÍCH HOẠT BẤM GIỜ ĐỌC
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#12120f] border border-[#1f1f1a] p-4 rounded flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase text-stone-500 tracking-wider">TỦ SÁCH TÀNG THƯ</p>
                    <p class="text-xl font-bold mt-1 text-stone-200">12 <span class="text-xs text-stone-500 font-normal">quyển</span></p>
                </div>
                <span class="text-xl opacity-40">🗄️</span>
            </div>
            <div class="bg-[#12120f] border border-[#1f1f1a] p-4 rounded flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase text-stone-500 tracking-wider">ĐÃ ĐỌC XONG</p>
                    <p class="text-xl font-bold mt-1 text-stone-200">5 <span class="text-xs text-stone-500 font-normal">quyển</span></p>
                </div>
                <span class="text-xl opacity-40">🔖</span>
            </div>
            <div class="bg-[#12120f] border border-[#1f1f1a] p-4 rounded flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase text-stone-500 tracking-wider">CHUỖI ĐỘC BẢN</p>
                    <p class="text-xl font-bold mt-1 text-stone-200">8 <span class="text-xs text-stone-500 font-normal">ngày</span></p>
                </div>
                <span class="text-xl opacity-40">🔥</span>
            </div>
            <div class="bg-[#12120f] border border-[#1f1f1a] p-4 rounded flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase text-stone-500 tracking-wider">THỜI ĐỌC TÍCH LŨY</p>
                    <p class="text-xl font-bold mt-1 text-stone-200">24.5 <span class="text-xs text-stone-500 font-normal">giờ</span></p>
                </div>
                <span class="text-xl opacity-40">⏳</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="serif-title text-lg font-medium gold-text">Cường Độ Đọc Gần Đây</h3>
                        <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-0.5">XEM SỐ LƯỢNG PHÚT ĐÃ RÈN LUYỆN</p>
                    </div>
                    <span class="text-[10px] bg-[#1a1a15] border border-[#2d2d24] px-2 py-1 rounded text-stone-400">7 NGÀY QUA</span>
                </div>
                <div class="h-56 w-full relative">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>

            <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg flex flex-col justify-between">
                <div>
                    <h3 class="serif-title text-lg font-medium gold-text">Cấu Trúc Thể Loại</h3>
                    <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-0.5">TỶ LỆ ĐẦU SÁCH LƯU TRỮ</p>
                </div>

                <div class="flex justify-center my-4 h-40 relative">
                    <canvas id="donutChart"></canvas>
                </div>

                <div class="space-y-1.5 text-xs">
                    <?php foreach ($genres as $genre): ?>
                        <div class="flex justify-between items-center text-stone-400">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full inline-block" style="background-color: <?= $genre['color'] ?>;"></span>
                                <span><?= $genre['name'] ?></span>
                            </div>
                            <span class="font-medium text-stone-300"><?= $genre['count'] ?> quyển</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="serif-title text-lg font-medium gold-text">Tiến Trình Nghiên Cứu</h3>
                    <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-0.5">CẬP NHẬT NHANH TRANG ĐỌC CỦA BẠN</p>
                </div>
                <a href="#" class="text-xs gold-text hover:underline tracking-wide flex items-center gap-1 uppercase font-medium">
                    XEM TẤT CẢ TÀNG THƯ ❯
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($current_books as $book): ?>
                    <div class="bg-[#171714] border border-[#262620] p-4 rounded flex gap-4 items-center">
                        <img src="<?= $book['image'] ?>" alt="Book Cover" class="w-14 h-20 object-cover rounded shadow border border-stone-800">
                        <div class="flex-grow space-y-2">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="bg-amber-950/60 border border-amber-900 text-amber-400 text-[9px] px-1.5 py-0.5 rounded font-medium">ĐANG ĐỌC</span>
                                    <h4 class="font-semibold text-stone-200 mt-1 text-sm"><?= $book['title'] ?></h4>
                                    <p class="text-xs text-stone-500 italic"><?= $book['author'] ?></p>
                                </div>
                                <span class="text-xs font-bold gold-text"><?= $book['progress'] ?>%</span>
                            </div>

                            <div class="w-full bg-[#262621] h-1.5 rounded-full overflow-hidden">
                                <div class="gold-bg h-full rounded-full" style="width: <?= $book['progress'] ?>%;"></div>
                            </div>

                            <div class="flex justify-between items-center pt-1">
                                <span class="text-[11px] text-stone-500"><?= $book['current_page'] ?> / <?= $book['total_page'] ?> trang</span>
                                <div class="flex gap-2">
                                    <button class="bg-[#21211c] hover:bg-[#2d2d26] text-stone-300 border border-[#33332b] px-2 py-1 rounded text-[10px] transition">NHẬP TRANG</button>
                                    <button class="bg-amber-950/20 hover:bg-amber-950/40 text-amber-400 border border-amber-900/40 px-2 py-1 rounded text-[10px] transition">+10 TRANG</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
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

    <script>
        // Cấu hình vẽ Biểu đồ đường (Cường độ đọc)
        const ctxLine = document.getElementById('lineChart').getContext('2d');
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: ['04-12', '05-02', '05-25', '06-10'],
                datasets: [{
                    label: 'Số phút đọc',
                    data: [45, 55, 30, 48],
                    borderColor: '#d4af37',
                    borderWidth: 2,
                    backgroundColor: 'rgba(212, 175, 55, 0.06)',
                    fill: true,
                    tension: 0.4, // Tạo đường cong mềm mại mượt mà
                    pointRadius: 0, // Ẩn các nút chấm tròn theo UI gốc
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#55554e',
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        min: 0,
                        max: 60,
                        border: {
                            dash: [4, 4]
                        },
                        grid: {
                            color: '#1f1f1a'
                        },
                        ticks: {
                            stepSize: 15,
                            color: '#55554e',
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });

        // Cấu hình vẽ Biểu đồ tròn rỗng (Cấu trúc thể loại)
        const ctxDonut = document.getElementById('donutChart').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [2, 1, 1, 1, 1],
                    backgroundColor: ['#9333ea', '#10b981', '#f59e0b', '#ec4899', '#0ea5e9'],
                    borderWidth: 3,
                    borderColor: '#12120f'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%', // Độ rộng rỗng phía trong
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>

</html>