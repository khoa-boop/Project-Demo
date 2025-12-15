<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Logic điều hướng
if (isset($_SESSION['user_id'])) {
    $ctaLink = 'index.php?page=dashboard';
    $ctaText = 'Vào Dashboard';
} else {
    $ctaLink = 'index.php?page=placement';
    $ctaText = 'Kiểm tra trình độ'; 
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EngVerse - Học Tiếng Anh 4.0</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #ff9f43, #ff6b6b);
            --secondary-gradient: linear-gradient(135deg, #6a62d2, #8e44ad);
        }

        /* ==================================================
           [FIX LỖI QUAN TRỌNG] 
           Đảm bảo Navbar luôn nằm TRÊN CÙNG và nhận click 
           ================================================== */
        nav.navbar {
            position: fixed !important;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 999999 !important; /* Số cực lớn */
            pointer-events: auto !important; /* Bắt buộc nhận sự kiện chuột */
        }

        /* Hạ thấp Hero Section xuống đáy */
        .hero-section {
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=2071&auto=format&fit=crop'); 
            background-size: cover; background-position: center;
            
            min-height: 550px;
            padding-top: 150px; /* Tăng padding để nội dung không bị Header che */
            padding-bottom: 80px;
            
            color: white; text-align: center;
            margin-top: -80px; /* Kéo lên để trùm background */
            z-index: 1 !important; /* Thấp hơn Navbar rất nhiều */
        }
        
        .hero-section::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85), rgba(76, 29, 149, 0.8)); 
            z-index: -1; /* Nằm dưới nội dung text */
        }

        .hero-content { 
            position: relative; 
            z-index: 10; /* Nổi lên trên lớp phủ */
        }

        /* -------------------------------------------------- */

        .hero-title { font-family: 'Patrick Hand', cursive; font-size: 4rem; line-height: 1.1; margin-bottom: 20px; text-shadow: 2px 2px 10px rgba(0,0,0,0.5); }
        .hero-highlight { color: #ffd700; text-shadow: 0 0 20px rgba(255, 215, 0, 0.5); }
        .hero-subtitle { font-size: 1.2rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 35px; max-width: 700px; margin-left: auto; margin-right: auto; font-weight: 300; }

        /* Buttons */
        .hero-btn { 
            padding: 12px 35px; border-radius: 50px; font-weight: 700; font-size: 1rem; 
            text-decoration: none; display: inline-flex; align-items: center; justify-content: center;
            transition: all 0.3s ease; 
            position: relative; z-index: 20; /* Đảm bảo nút Hero bấm được */
        }

        .btn-gradient-primary {
            background: var(--primary-gradient);
            color: white !important; border: none;
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.5);
        }
        .btn-gradient-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 107, 107, 0.6);
            color: white !important;
        }

        .btn-outline-light-custom {
            background: rgba(255, 255, 255, 0.1); border: 2px solid white; color: white !important;
            backdrop-filter: blur(5px);
        }
        .btn-outline-light-custom:hover {
            background: white; color: #6a62d2 !important; transform: translateY(-3px);
        }

        /* Skill Cards */
        .skill-card { 
            background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 24px; 
            padding: 40px 30px; text-align: center; height: 100%; transition: 0.4s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .skill-card:hover { transform: translateY(-10px); border-color: var(--primary-color); box-shadow: 0 20px 50px rgba(106, 98, 210, 0.15); }
        .icon-circle { width: 80px; height: 80px; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; font-size: 2rem; color: white; transform: rotate(-5deg); transition: 0.3s; }
        .skill-card:hover .icon-circle { transform: rotate(0deg) scale(1.1); }
        
        /* Icon Colors */
        .listening-card .icon-circle { background: linear-gradient(135deg, #6c5ce7, #a29bfe); }
        .reading-card .icon-circle { background: linear-gradient(135deg, #fd79a8, #e84393); }
        .speaking-card .icon-circle { background: linear-gradient(135deg, #0984e3, #74b9ff); }
        .writing-card .icon-circle { background: linear-gradient(135deg, #00b894, #55efc4); }
        .vocab-card .icon-circle { background: linear-gradient(135deg, #fdcb6e, #ffeaa7); }
        .grammar-card .icon-circle { background: linear-gradient(135deg, #636e72, #b2bec3); }

        .skill-card h3 { font-family: 'Patrick Hand', cursive; font-size: 2rem; margin-bottom: 15px; color: var(--text-main); }
        .skill-card p { color: var(--text-muted); font-size: 1rem; margin-bottom: 25px; }
        
        .explore-btn { width: 100%; padding: 12px; border-radius: 12px; background: var(--bg-body); color: var(--text-main); font-weight: 700; display: block; border: 1px solid var(--border-color); text-decoration: none; transition: 0.3s; }
        .listening-card:hover .explore-btn { background: #6c5ce7; color: white; border-color: #6c5ce7; }
        .reading-card:hover .explore-btn { background: #e84393; color: white; border-color: #e84393; }
        .speaking-card:hover .explore-btn { background: #0984e3; color: white; border-color: #0984e3; }
        .writing-card:hover .explore-btn { background: #00b894; color: white; border-color: #00b894; }
        .vocab-card:hover .explore-btn { background: #fdcb6e; color: white; border-color: #fdcb6e; }
        .grammar-card:hover .explore-btn { background: #636e72; color: white; border-color: #636e72; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<section class="hero-section">
    <div class="container hero-content">
        <div class="row justify-content-center">
            <div class="col-lg-10 animate__animated animate__fadeInUp">
                
                <span class="badge bg-white bg-opacity-25 border border-white border-opacity-50 mb-3 px-4 py-2 rounded-pill fw-bold">
                    🚀 Start Learning Today
                </span>
                
                <h1 class="hero-title">
                    Chinh phục tiếng Anh <br> 
                    <span class="hero-highlight" style="color: #ffd700;">Dễ dàng & Hiệu quả</span>
                </h1>
                
                <p class="hero-subtitle">
                    Nền tảng học tập toàn diện 4 kỹ năng với lộ trình cá nhân hóa và công nghệ AI.
                </p>
                
                <div class="d-flex gap-3 justify-content-center mb-5">
                    <a href="<?php echo $ctaLink; ?>" class="hero-btn btn-gradient-primary">
                        <?php echo $ctaText; ?> <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="#skills" class="hero-btn btn-outline-light-custom">
                        Khám phá ngay
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<div class="container my-5 py-5" id="skills">
    <div class="text-center mb-5">
        <h2 style="font-family: 'Patrick Hand', cursive; font-size: 3rem; color: var(--text-main);">
            Lộ trình toàn diện<span style="color: #ff6b6b">.</span>
        </h2>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <div class="col"><a href="index.php?page=listening" class="text-decoration-none"><div class="skill-card listening-card"><div class="icon-circle"><i class="bi bi-headphones"></i></div><h3>Listening</h3><p>Luyện nghe đa dạng chủ đề.</p><span class="explore-btn">Luyện nghe</span></div></a></div>
        <div class="col"><a href="index.php?page=speaking" class="text-decoration-none"><div class="skill-card speaking-card"><div class="icon-circle"><i class="bi bi-mic-fill"></i></div><h3>Speaking</h3><p>Luyện nói cùng AI.</p><span class="explore-btn">Luyện nói</span></div></a></div>
        <div class="col"><a href="index.php?page=writing" class="text-decoration-none"><div class="skill-card writing-card"><div class="icon-circle"><i class="bi bi-pencil-square"></i></div><h3>Writing</h3><p>Viết bài và chấm điểm.</p><span class="explore-btn">Luyện viết</span></div></a></div>
        <div class="col"><a href="index.php?page=reading" class="text-decoration-none"><div class="skill-card reading-card"><div class="icon-circle"><i class="bi bi-book-half"></i></div><h3>Reading</h3><p>Đọc hiểu văn bản.</p><span class="explore-btn">Luyện đọc</span></div></a></div>
        <div class="col"><a href="index.php?page=vocabulary" class="text-decoration-none"><div class="skill-card vocab-card"><div class="icon-circle"><i class="bi bi-card-text"></i></div><h3>Vocabulary</h3><p>Học từ vựng Flashcard.</p><span class="explore-btn">Học từ mới</span></div></a></div>
        <div class="col"><a href="index.php?page=grammar" class="text-decoration-none"><div class="skill-card grammar-card"><div class="icon-circle"><i class="bi bi-journal-check"></i></div><h3>Grammar</h3><p>Ngữ pháp căn bản.</p><span class="explore-btn">Ôn ngữ pháp</span></div></a></div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>