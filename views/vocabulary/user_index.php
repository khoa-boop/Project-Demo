<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    /* --- CSS CHO TRANG TOPIC (Đồng bộ Dark Mode) --- */
    
    /* 1. Tiêu đề */
    .hero-title { color: var(--text-main); }
    .hero-desc { color: var(--text-muted); }

    /* 2. Thẻ Card */
    .topic-card {
        background: var(--bg-card) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 24px;
        padding: 30px;
        text-align: center; /* Căn giữa nội dung */
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 10px 30px var(--shadow-color) !important;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Hiệu ứng Hover: Nổi lên và viền đổi màu */
    .topic-card:hover {
        transform: translateY(-10px);
        border-color: var(--primary-color) !important;
        box-shadow: 0 15px 40px rgba(106, 98, 210, 0.2) !important;
    }

    /* 3. Hình tròn chứa Icon (Nằm gọn trong khung) */
    .icon-circle-wrapper {
        width: 80px; height: 80px;
        border-radius: 50%; /* Tạo hình tròn hoàn hảo */
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 20px;
        font-size: 2rem;
        color: white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }

    .topic-card:hover .icon-circle-wrapper {
        transform: scale(1.1) rotate(10deg); /* Hiệu ứng lắc nhẹ khi hover */
    }

    /* 4. Chữ và Nút */
    .topic-name { 
        font-family: 'Be Vietnam Pro', sans-serif; 
        font-weight: 700; 
        font-size: 1.25rem;
        color: var(--text-main); 
        margin-bottom: 10px;
    }
    
    .topic-desc { 
        font-size: 0.95rem; 
        color: var(--text-muted); 
        margin-bottom: 25px;
        flex-grow: 1; /* Đẩy nút xuống đáy */
    }

    .btn-start {
        background: var(--bg-body);
        color: var(--text-main);
        border: 1px solid var(--border-color);
        padding: 8px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.2s;
    }

    .topic-card:hover .btn-start {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
</style>

<div style="height: 80px;"></div>

<div class="container py-5">
    
    <div class="text-center mb-5 animate__animated animate__fadeInDown">
        <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill fw-bold">
            🌟 Start Learning Today
        </span>
        <h1 class="display-4 fw-bolder mb-3 hero-title">
            Explore Vocabulary <span style="background: linear-gradient(135deg, #6a62d2, #ff6b6b); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Topics</span>
        </h1>
        <p class="lead mx-auto hero-desc" style="max-width: 600px;">
            Chọn một chủ đề yêu thích và bắt đầu hành trình chinh phục từ vựng tiếng Anh qua Flashcard 3D sinh động.
        </p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php 
        $categories = [
            ['name' => 'Schools', 'icon' => 'bi-building', 'color' => '#6a62d2', 'desc' => 'Lớp học, trường học'],
            ['name' => 'Examination', 'icon' => 'bi-pencil-square', 'color' => '#ff6b6b', 'desc' => 'Thi cử, điểm số'],
            ['name' => 'Extracurricular Activities', 'icon' => 'bi-activity', 'color' => '#20bf6b', 'desc' => 'Hoạt động ngoại khóa'],
            ['name' => 'School Supplies', 'icon' => 'bi-backpack', 'color' => '#fa8231', 'desc' => 'Dụng cụ học tập'],
            ['name' => 'School Subjects', 'icon' => 'bi-book', 'color' => '#0984e3', 'desc' => 'Các môn học'],
            ['name' => 'Body', 'icon' => 'bi-person-arms-up', 'color' => '#eb3b5a', 'desc' => 'Cơ thể con người'],
            ['name' => 'Colours', 'icon' => 'bi-palette', 'color' => '#fd9644', 'desc' => 'Màu sắc cuộc sống'],
            ['name' => 'Feelings', 'icon' => 'bi-emoji-smile', 'color' => '#a55eea', 'desc' => 'Cảm xúc & Tâm trạng'],
            ['name' => 'Family', 'icon' => 'bi-people', 'color' => '#2d98da', 'desc' => 'Gia đình thân yêu'],
        ];
        
        foreach ($categories as $cat): 
        ?>
        <div class="col animate__animated animate__fadeInUp">
            <a href="index.php?page=vocabulary&category=<?= urlencode($cat['name']) ?>" class="text-decoration-none">
                <div class="topic-card">
                    
                    <div class="icon-circle-wrapper" style="background: <?= $cat['color'] ?>;">
                        <i class="bi <?= $cat['icon'] ?>"></i>
                    </div>
                    
                    <h5 class="topic-name"><?= $cat['name'] ?></h5>
                    <p class="topic-desc"><?= $cat['desc'] ?></p>
                    
                    <span class="btn-start">
                        Học ngay <i class="bi bi-arrow-right ms-1"></i>
                    </span>

                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>