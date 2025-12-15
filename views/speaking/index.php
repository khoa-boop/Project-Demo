<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speaking Library - EngVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=Noto+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- DARK MODE CONFIG --- */
        :root {
            --primary-gradient: linear-gradient(135deg, #6a62d2, #8e44ad);
            --shadow-soft: 0 15px 35px rgba(106, 98, 210, 0.1);
            --shadow-hover: 0 25px 50px rgba(106, 98, 210, 0.25);
        }

        /* Override cho index.php */
        body {
            background: var(--bg-body); /* Theme aware */
            min-height: 100vh;
            font-family: 'Noto Sans', sans-serif;
            color: var(--text-main);
            transition: background 0.3s;
        }

        /* HERO SECTION */
        .hero-section { text-align: center; margin-bottom: 3rem; }
        .hero-title {
            font-family: 'Outfit', sans-serif; font-weight: 800;
            background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            margin-bottom: 15px; letter-spacing: -1px;
        }
        .hero-desc { color: var(--text-muted); font-size: 1.1rem; max-width: 700px; margin: 0 auto; }

        /* TABS (NAV PILLS) */
        .tabs-container { display: flex; justify-content: center; margin-bottom: 4rem; }
        .nav-pills {
            background: var(--bg-card); /* Theme aware */
            padding: 10px; border-radius: 60px;
            display: inline-flex; box-shadow: 0 10px 30px var(--shadow-color); 
            border: 1px solid var(--border-color); gap: 5px;
        }
        .nav-pills .nav-link {
            color: var(--text-main) !important; font-weight: 700; font-family: 'Outfit', sans-serif;
            border-radius: 50px; padding: 12px 40px; transition: all 0.3s ease; background: transparent;
        }
        .nav-pills .nav-link:hover { 
            background: var(--bg-body); 
            color: var(--primary-color) !important; 
        }
        .nav-pills .nav-link.active {
            background: var(--primary-gradient) !important; color: white !important;
            box-shadow: 0 5px 15px rgba(106, 98, 210, 0.4); transform: scale(1.05);
        }

        /* BACK BUTTON */
        .btn-back {
            background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-muted); 
            border-radius: 50px; padding: 10px 25px; font-weight: 700; 
            transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px;
            box-shadow: 0 5px 15px var(--shadow-color); text-decoration: none;
        }
        .btn-back:hover { background: var(--primary-color); color: white; transform: translateX(-5px); border-color: transparent; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>
<div style="height: 40px;"></div>

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left"></i> Trang chủ
        </a>
    </div>

    <div class="hero-section fade-in-up">
        <h1 class="display-4 hero-title">IELTS Speaking Library</h1>
        <p class="hero-desc">Luyện tập mọi chủ đề theo trình độ mục tiêu của riêng bạn.</p>
    </div>

    <div class="tabs-container">
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-all">Tất cả</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-part1">Part 1</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-part2">Part 2</button></li>
             <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-part3">Part 3</button></li>
        </ul>
    </div>

    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-all">
            <div class="row g-4">
                <?php foreach ($topics as $t): include 'views/speaking/topic_item_design.php'; endforeach; ?>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-part1">
            <div class="row g-4">
                <?php foreach ($topics as $t): if($t['part'] == 'Part 1'): include 'views/speaking/topic_item_design.php'; endif; endforeach; ?>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-part2">
            <div class="row g-4">
                <?php foreach ($topics as $t): if($t['part'] == 'Part 2'): include 'views/speaking/topic_item_design.php'; endif; endforeach; ?>
            </div>
        </div>
         <div class="tab-pane fade" id="pills-part3">
            <div class="row g-4">
                <?php foreach ($topics as $t): if($t['part'] == 'Part 3'): include 'views/speaking/topic_item_design.php'; endif; endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>