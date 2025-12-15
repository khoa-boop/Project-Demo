<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listening Levels - EngVerse</title>
    </head>
<body>
<?php include 'includes/header.php'; ?>

<style>
    /* Hero Gradient giữ nguyên vì nó đẹp trên cả 2 nền */
    .hero-bg { 
        background: linear-gradient(135deg, #6a62d2, #8e44ad); 
        padding: 100px 0 60px; border-radius: 0 0 50px 50px; 
        color: white; margin-bottom: 50px; 
    }
    
    .level-card { 
        background: var(--bg-card); /* Theme aware */
        border: 1px solid var(--border-color); /* Thêm viền mờ */
        border-radius: 20px; padding: 30px; transition: 0.3s; 
        height: 100%; box-shadow: 0 10px 30px var(--shadow-color); 
        text-align: center; 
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
    }
    
    .btn-go { 
        width: 100%; border-radius: 50px; 
        background: var(--bg-body); /* Nền nút trùng nền body */
        color: var(--text-main); 
        font-weight: 700; border: 1px solid var(--border-color); 
        padding: 10px; transition: 0.3s; 
    }
    
    .level-card:hover .btn-go { 
        background: var(--primary-color); color: white; border-color: var(--primary-color); 
    }
    
    /* Chỉnh màu chữ tiêu đề trong card */
    .level-card h3 { color: var(--text-main) !important; }
    .level-card p { color: var(--text-muted) !important; }
</style>

<div class="hero-bg text-center">
    <h1 class="fw-bold display-4" style="font-family: 'Outfit', sans-serif;">Luyện Nghe Tiếng Anh</h1>
    <p class="opacity-75">Chọn cấp độ phù hợp để bắt đầu hành trình chinh phục kỹ năng nghe.</p>
</div>

<div class="container pb-5">
    <div class="row g-4 justify-content-center">
        <?php 
        $levels = [
            'A1' => ['name' => 'A1 Beginner', 'desc' => 'Câu ngắn, chủ đề quen thuộc.', 'bg' => 'linear-gradient(135deg, #00b894, #55efc4)', 'icon' => 'bi-bicycle'],
            'A2' => ['name' => 'A2 Elementary', 'desc' => 'Hội thoại đời sống hàng ngày.', 'bg' => 'linear-gradient(135deg, #0984e3, #74b9ff)', 'icon' => 'bi-scooter'],
            'B1' => ['name' => 'B1 Intermediate', 'desc' => 'Chuẩn công việc & du lịch.', 'bg' => 'linear-gradient(135deg, #fdcb6e, #ffeaa7)', 'icon' => 'bi-car-front'],
            'B2' => ['name' => 'B2 Upper-Int.', 'desc' => 'Thảo luận chuyên sâu, tin tức.', 'bg' => 'linear-gradient(135deg, #e17055, #fab1a0)', 'icon' => 'bi-airplane-engines'],
            'C1' => ['name' => 'C1 Advanced', 'desc' => 'Ngôn ngữ học thuật phức tạp.', 'bg' => 'linear-gradient(135deg, #6c5ce7, #a29bfe)', 'icon' => 'bi-rocket-takeoff'],
        ];
        foreach ($levels as $code => $info): ?>
        <div class="col-md-6 col-lg-4">
            <a href="index.php?page=listening&level=<?php echo $code; ?>" class="text-decoration-none">
                <div class="level-card">
                    <div class="icon-box" style="background: <?php echo $info['bg']; ?>"><i class="bi <?php echo $info['icon']; ?>"></i></div>
                    <h3 class="fw-bold mb-2"><?php echo $info['name']; ?></h3>
                    <p class="small mb-4"><?php echo $info['desc']; ?></p>
                    <button class="btn-go">Bắt đầu <i class="bi bi-arrow-right"></i></button>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>