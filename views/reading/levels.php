<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reading Levels - EngVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>

<style>
    /* Hero Gradient giữ nguyên vì đẹp trên cả 2 nền */
    .hero-bg { 
        background: linear-gradient(135deg, #6a62d2, #8e44ad); 
        padding: 100px 0 60px; 
        border-radius: 0 0 50px 50px; 
        color: white; 
        margin-bottom: 50px; 
        position: relative; overflow: hidden;
    }
    
    .hero-bg::before {
        content: ""; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
        animation: rotate 60s linear infinite;
    }
    @keyframes rotate { 100% { transform: rotate(360deg); } }

    /* Level Card - Dark Mode Aware */
    .level-card { 
        background: var(--bg-card); /* Theme aware */
        border: 1px solid var(--border-color); 
        border-radius: 20px; 
        padding: 30px; transition: 0.3s; height: 100%; 
        box-shadow: 0 10px 30px var(--shadow-color); 
        text-align: center; position: relative; overflow: hidden;
    }
    .level-card:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 20px 50px rgba(106, 98, 210, 0.2); 
        border-color: var(--primary-color);
    }
    
    .icon-box { 
        width: 70px; height: 70px; border-radius: 50%; 
        display: flex; align-items: center; justify-content: center; 
        font-size: 2rem; margin: 0 auto 20px; color: white; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .btn-go { 
        width: 100%; border-radius: 50px; 
        background: var(--bg-body); /* Theme aware */
        color: var(--text-main); 
        font-weight: 700; border: 1px solid var(--border-color); 
        padding: 12px; transition: 0.3s; 
    }
    .level-card:hover .btn-go { 
        background: var(--primary-color); color: white; border-color: var(--primary-color);
    }

    /* Text Colors */
    .level-title { color: var(--text-main); font-family: 'Outfit', sans-serif; }
    .level-desc { color: var(--text-muted); min-height: 40px; }
</style>

<div class="hero-bg text-center position-relative">
    <div class="container position-relative" style="z-index: 2;">
        <span class="badge bg-white bg-opacity-25 border border-white border-opacity-25 rounded-pill px-3 py-2 mb-3">
            📖 Reading Skills
        </span>
        <h1 class="fw-bold display-4 mb-3" style="font-family: 'Outfit', sans-serif;">Luyện Đọc Hiểu</h1>
        <p class="opacity-75 lead mx-auto" style="max-width: 600px;">
            Cải thiện vốn từ vựng và kỹ năng đọc hiểu qua các bài đọc được phân cấp độ chuẩn CEFR.
        </p>
    </div>
</div>

<div class="container pb-5" style="margin-top: -30px;">
    <div class="row g-4 justify-content-center">
        <?php 
        $levels = [
            'A1' => ['name' => 'A1 Beginner', 'desc' => 'Đoạn văn ngắn, email đơn giản, từ vựng quen thuộc.', 'bg' => 'linear-gradient(135deg, #00b894, #55efc4)', 'icon' => 'bi-book'],
            'A2' => ['name' => 'A2 Elementary', 'desc' => 'Thông báo, biển báo, quảng cáo và văn bản ngắn.', 'bg' => 'linear-gradient(135deg, #0984e3, #74b9ff)', 'icon' => 'bi-journal-text'],
            'B1' => ['name' => 'B1 Intermediate', 'desc' => 'Hiểu ý chính các bài báo, sự kiện và mô tả công việc.', 'bg' => 'linear-gradient(135deg, #fdcb6e, #ffeaa7)', 'icon' => 'bi-newspaper'],
            'B2' => ['name' => 'B2 Upper-Int.', 'desc' => 'Bài đọc dài, quan điểm, tin tức thời sự và báo cáo.', 'bg' => 'linear-gradient(135deg, #e17055, #fab1a0)', 'icon' => 'bi-eyeglasses'],
            'C1' => ['name' => 'C1 Advanced', 'desc' => 'Văn bản học thuật phức tạp, sách chuyên khảo, nghiên cứu.', 'bg' => 'linear-gradient(135deg, #6c5ce7, #a29bfe)', 'icon' => 'bi-mortarboard'],
        ];
        
        foreach ($levels as $code => $info): ?>
        <div class="col-md-6 col-lg-4">
            <a href="index.php?page=reading&level=<?php echo $code; ?>" class="text-decoration-none">
                <div class="level-card">
                    <div class="icon-box" style="background: <?php echo $info['bg']; ?>">
                        <i class="bi <?php echo $info['icon']; ?>"></i>
                    </div>
                    <h3 class="fw-bold mb-2 level-title"><?php echo $info['name']; ?></h3>
                    <p class="small mb-4 level-desc"><?php echo $info['desc']; ?></p>
                    
                    <button class="btn-go">
                        Bắt đầu đọc <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>