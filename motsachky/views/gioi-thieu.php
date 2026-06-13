<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mọt Sách Ký - Không Gian Khải Luận</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@1,400;1,500;1,600&display=swap" rel="stylesheet">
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
        
        <div class="border-b border-[#1f1f1b] pb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="serif-title text-2xl font-medium gold-text">Không Gian Khải Luận & Cảm Nhận Tri Thức</h2>
                <p class="text-[10px] text-stone-500 uppercase tracking-wider mt-1">KHÔNG GIAN TÀNG TRỮ CÁC BÀI PHÊ BÌNH SÂU SẮC, TRÍCH DẪN TRIẾT LÝ VÀ BÌNH THẢO TÂM HỒN MỘC MẠC TỪ ĐỘC GIẢ.</p>
            </div>
            <span class="text-[10px] tracking-widest text-amber-400/80 border gold-border px-3 py-1 rounded bg-amber-950/10 font-medium">
                ✨ MỌT SÁCH KÝ HUB
            </span>
        </div>

        <div class="flex gap-4 border-b border-[#1f1f1a] pb-px text-xs">
            <button class="bg-[#1a1a15] text-amber-400 border border-b-0 border-[#1f1f1a] px-4 py-2 rounded-t font-medium flex items-center gap-1">
                <span>ⓘ</span> GIỚI THIỆU ĐỒNG HÀNH
            </button>
            <button class="text-stone-500 hover:text-stone-300 px-4 py-2 transition flex items-center gap-1">
                <span>📋</span> TÁC PHẨM KHẢI LUẬN (4)
            </button>
            <button class="text-stone-500 hover:text-stone-300 px-4 py-2 transition flex items-center gap-1">
                <span>💬</span> GÓC SAN SẺ CẢM XÚC (4)
            </button>
        </div>

        <div class="bg-[#12120f] border border-[#1f1f1a] rounded-lg p-12 text-center space-y-6 max-w-5xl mx-auto my-4">
            <span class="text-[10px] text-amber-500 tracking-[0.25em] font-medium uppercase block">TUYÊN NGÔN ĐỌC SÁCH</span>
            <h3 class="serif-title text-xl md:text-3xl gold-text font-medium leading-relaxed max-w-4xl mx-auto">
                “Sách là tinh túy kết tinh của ngàn năm văn hiến cổ xưa, người đọc sách chính là mầm sống kết nối thế giới thực tại với lâu đài vĩnh cửu của tri thức.”
            </h3>
            <p class="text-stone-400 max-w-2xl mx-auto text-xs md:text-sm leading-relaxed font-light">
                Chào mừng bạn đã ghé thăm <strong>Mọt Sách Ký (Bookworm Journals)</strong>! Nơi đây không có chỗ cho những ồn ào công nghệ khô khan. Chúng tôi vun đắp một không gian tịnh tâm mộc mạc, tôn vinh thói quen viết lời phê bình, tổng duyệt cảm xúc và lưu giữ tinh hoa tri lý ẩn giấu sau những gáy sách vàng son.
            </p>
            <div class="flex justify-center gap-3 pt-2">
                <button class="gold-bg hover:bg-amber-500 text-black font-semibold px-4 py-2 rounded text-xs tracking-wider transition uppercase">
                    KHÁM PHÁ REVIEW SÁCH
                </button>
                <button class="border border-[#33332b] hover:border-stone-500 text-stone-300 px-4 py-2 rounded text-xs tracking-wider transition uppercase bg-[#171714]">
                    ĐỌC DÒNG CẢM NHẬN VỤN VẶT
                </button>
            </div>
        </div>

        <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg space-y-4">
            <div class="flex items-center gap-2">
                <span class="bg-emerald-950 text-emerald-400 text-[9px] px-1.5 py-0.5 rounded font-mono font-bold tracking-wider border border-emerald-900">KHAI BẢN VẠN NĂNG OFFLINE</span>
                <h4 class="text-stone-200 font-semibold tracking-wide text-xs md:text-sm">Tải Xuống Tác Bản Standalone (File .HTML Độc Lập)</h4>
            </div>
            <p class="text-stone-500 text-xs font-light">
                Do cơ chế bảo mật của khung trình duyệt (iframe), tính năng tải về trực tiếp có thể bị chặn trên một số thiết bị hoặc mạng. Chúng tôi đã thiết kế sẵn <strong>3 phương án siêu tốc</strong> để bạn luôn luôn lấy được file thành công:
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <button class="gold-bg hover:bg-amber-500 text-black font-medium p-3 rounded text-xs transition flex items-center justify-center gap-1.5 uppercase">
                    <span>📥</span> CÁCH 1: TẢI TRỰC TIẾP (BLOB)
                </button>
                <button class="border border-[#262620] hover:border-stone-500 text-stone-300 p-3 rounded text-xs transition flex items-center justify-center gap-1.5 bg-[#171714] uppercase">
                    <span>🔗</span> CÁCH 2: MỞ TAB MỚI (CTRL + S)
                </button>
                <button class="border border-[#262620] hover:border-stone-500 text-stone-300 p-3 rounded text-xs transition flex items-center justify-center gap-1.5 bg-[#171714] uppercase">
                    <span>📋</span> CÁCH 3: SAO CHÉP TOÀN BỘ MÃ
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 text-[11px] text-stone-400 leading-relaxed border-t border-[#1f1f1a]">
                <div class="space-y-1">
                    <h5 class="font-semibold text-amber-500/90">📌 HƯỚNG DẪN CÁCH 1 & 2</h5>
                    <p class="text-stone-500 font-light">Nếu bấm **Cách 1** bị chặn, bạn hãy chọn **Cách 2** để mở file trong tab độc lập mới. Tại tab đó, bạn chỉ cần nhấn tổ hợp phím **Ctrl + S** (hoặc Cmd+S trên Mac), hoặc click chuột phải chọn **"Lưu trang thành..."** (Save Page As) ra màn hình máy tính.</p>
                </div>
                <div class="space-y-1">
                    <h5 class="font-semibold text-amber-500/90">📌 HƯỚNG DẪN CÁCH 3</h5>
                    <p class="text-stone-500 font-light">Nếu không muốn tải, hãy bấm **Cách 3** để copy mã nguồn. Sau đó, tại máy tính của bạn, chuột phải tạo file text mới, dán mã vào và đổi tên hoàn chỉnh thành <code class="text-stone-300 font-mono bg-[#1a1a15] px-1 rounded text-[10px]">mot_sach_ky_standalone.html</code> là chạy được ngay!</p>
                </div>
                <div class="space-y-1">
                    <h5 class="font-semibold text-amber-500/90">🚀 KHỞI CHẠY VS CODE</h5>
                    <p class="text-stone-500 font-light">Sau khi lưu file về máy tính, bạn chỉ cần click đúp vào file để mở trong trình duyệt bất kỳ lúc nào mà không cần mạng. Hoặc kéo file vào VS Code, click chuột phải chọn <strong class="text-stone-300">"Open with Live Server"</strong> để chạy lập tức!</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            
            <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg space-y-4">
                <div class="flex items-center gap-1.5 text-amber-500/90 font-medium uppercase tracking-wider text-xs">
                    <span>🎗️</span> MỌT SÁCH CỐT CÁCH
                </div>
                <p class="text-stone-400 text-xs leading-relaxed font-light">
                    Trang web được kiến thiết để đồng hành trọn vẹn cùng hành trình khai tâm của bạn. Mỗi khi một cuốn sách được thêm vào thư viện riêng tư của bạn, hành trình đó sẽ không dừng lại ở những con số trang hay lịch sử khô cứng.
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-3">
                        <span class="text-amber-500 mt-0.5">❯</span>
                        <div>
                            <h5 class="font-semibold text-stone-200 text-xs uppercase tracking-wide">Khai Thác Cảm Quan Cá Nhân</h5>
                            <p class="text-stone-500 font-light mt-0.5">Mỗi bài viết review là một cánh cửa tự bạch tâm hồn. Tự hỏi bản thân cuốn sách ấy đã thay đổi nhân sinh quan của bạn ở điểm nào.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 border-t border-[#1f1f1a] pt-3">
                        <span class="text-amber-500 mt-0.5">❯</span>
                        <div>
                            <h5 class="font-semibold text-stone-200 text-xs uppercase tracking-wide">Không Gian Học Tập Nhã Nhặn</h5>
                            <p class="text-stone-500 font-light mt-0.5">Phục hưng lối tôn thờ cổ điển, sử dụng màu sắc hoàng gia ấm cúng và phong văn thanh tao quý phái để khơi gợi cảm hứng viết mỗi ngày.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 border-t border-[#1f1f1a] pt-3">
                        <span class="text-amber-500 mt-0.5">❯</span>
                        <div>
                            <h5 class="font-semibold text-stone-200 text-xs uppercase tracking-wide">Bảo Tồn Di Sản Học Trình</h5>
                            <p class="text-stone-500 font-light mt-0.5">Cùng chung tay ghi dấu kỷ niệm văn thơ, chia sẻ tri thức tinh tuyển nhất cùng bạn đọc bốn phương cùng thăng hoa văn nghệ.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-[#12120f] border border-[#1f1f1a] p-6 rounded-lg space-y-5">
                <div class="flex items-center gap-1.5 text-amber-500/90 font-medium uppercase tracking-wider text-xs">
                    <span>❞</span> CẢM NHẬN TIÊU ĐIỂM TRONG TUẦN
                </div>

                <div class="bg-[#171714] border border-[#262620] p-5 rounded-lg space-y-3 relative">
                    <span class="text-6xl text-amber-900/30 font-serif absolute top-2 left-3 pointer-events-none">“</span>
                    <p class="text-stone-300 text-xs md:text-sm italic font-light leading-relaxed relative z-10">
                        “Nhận thức sâu sắc nhất khi ta đối diện cuốn sách triết học không nằm ở chỗ ta đồng thuận hay bài xích luận điểm của tác giả, mà là khoảnh khắc ta bàng hoàng nhận thấy những nếp nhăn định kiến của bản thân bấy lâu nay bỗng nhiên nứt vỡ thành trăm mảnh nhỏ...”
                    </p>
                    <div class="text-right text-[10px] text-amber-500 font-medium tracking-wide">
                        — Thu Hằng (Nhóm Trưởng Sách Ký)
                    </div>
                </div>

                <div class="space-y-2.5">
                    <span class="text-[10px] text-stone-500 uppercase tracking-wider block font-semibold">THỐNG KÊ TÂM HỒN ĐỌC SÁCH:</span>
                    <div class="space-y-2 text-xs">
                        <div class="bg-[#171714] border border-[#262620] px-4 py-2.5 rounded flex justify-between items-center">
                            <span class="text-stone-400">Bài cảm luận đã tích lũy:</span>
                            <span class="font-mono text-stone-200 font-bold">4 tác văn</span>
                        </div>
                        <div class="bg-[#171714] border border-[#262620] px-4 py-2.5 rounded flex justify-between items-center">
                            <span class="text-stone-400">Câu châm ngôn được đồng hành:</span>
                            <span class="font-mono text-stone-200 font-bold">4 câu từ</span>
                        </div>
                    </div>
                </div>

                <p class="text-center text-[10px] text-stone-600 italic tracking-wide pt-1">
                    * Tôn vinh nét văn chương thanh tao, phi công nghệ phi tạp niệm.
                </p>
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