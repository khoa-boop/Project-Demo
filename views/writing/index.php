<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writing Library - EngVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=Noto+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #ff9f43, #ff6b6b);
            --shadow-soft: 0 15px 35px rgba(255, 107, 107, 0.08);
            --shadow-hover: 0 25px 50px rgba(255, 107, 107, 0.2);
        }

        body { 
            background: var(--bg-body); 
            min-height: 100vh; 
            font-family: 'Noto Sans', sans-serif; 
            color: var(--text-main);
        }
        
        .hero-section { text-align: center; margin-bottom: 3rem; }
        .hero-title { 
            font-family: 'Outfit', sans-serif; font-weight: 800; 
            background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; 
            margin-bottom: 15px; letter-spacing: -1px; 
        }
        .hero-desc { color: var(--text-muted); font-size: 1.1rem; max-width: 700px; margin: 0 auto; }

        /* TABS CONTAINER */
        .tabs-container { display: flex; justify-content: center; margin-bottom: 3rem; }
        .main-tabs { 
            background: var(--bg-card); /* Theme aware */
            padding: 10px; border-radius: 60px; display: inline-flex; 
            box-shadow: 0 10px 30px var(--shadow-color); border: 1px solid var(--border-color); 
            gap: 10px; align-items: center; 
        }
        
        .main-tabs .nav-link { 
            color: var(--text-main) !important; font-weight: 800; font-family: 'Outfit', sans-serif; 
            border-radius: 50px; padding: 12px 35px; transition: all 0.3s ease; 
            background: transparent; border: 1px solid transparent; 
        }
        .main-tabs .nav-link:hover { background: var(--bg-body); color: #ff6b6b !important; }
        .main-tabs .nav-link.active { 
            background: var(--primary-gradient) !important; color: white !important; 
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.3); transform: scale(1.05); 
        }

        .btn-free-practice {
            text-decoration: none;
            color: #e67e22 !important;
            background: rgba(255, 159, 67, 0.1);
            border: 1px solid rgba(255, 159, 67, 0.3);
        }
        .btn-free-practice:hover {
            background: #ff9f43 !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 159, 67, 0.3);
        }

        /* SECTION TITLE */
        .section-title { 
            font-family: 'Outfit', sans-serif; font-weight: 700; 
            color: var(--text-muted); 
            margin-bottom: 20px; border-left: 5px solid #ff9f43; padding-left: 15px; 
        }
        
        /* BACK BUTTON */
        .btn-back { 
            background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-muted); 
            border-radius: 50px; padding: 10px 25px; font-weight: 700; 
            transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; 
            box-shadow: 0 5px 15px var(--shadow-color); text-decoration: none; 
        }
        .btn-back:hover { background: #ff6b6b; color: white; transform: translateX(-5px); border-color: transparent; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>
<div style="height: 40px;"></div>

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i> Trang chủ</a>
    </div>

    <div class="hero-section fade-in-up">
        <h1 class="display-4 hero-title">Writing Practice Center</h1>
        <p class="hero-desc">Luyện viết theo chủ đề có sẵn, chấm điểm theo trình độ mục tiêu của bạn.</p>
    </div>

    <div class="tabs-container">
        <ul class="nav nav-pills main-tabs" id="mainTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#general">General English</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#ielts">IELTS Preparation</button>
            </li>
            <li class="nav-item ps-2 border-start" style="border-color: var(--border-color)!important;">
                <a href="index.php?page=writing&action=create_custom" class="nav-link btn-free-practice">
                    <i class="bi bi-plus-circle-dotted me-1"></i> Free Practice
                </a>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="mainTabContent">
        <div class="tab-pane fade show active" id="general">
            <div class="row g-4">
                <?php foreach ($topics as $t): if($t['category'] == 'General'): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php include 'views/writing/topic_item_final.php'; ?>
                    </div>
                <?php endif; endforeach; ?>
            </div>
        </div>

        <div class="tab-pane fade" id="ielts">
            <h4 class="section-title">Academic Writing</h4>
            <div class="row g-4 mb-5">
                <?php foreach ($topics as $t): if(strpos($t['category'], 'IELTS Academic') !== false): ?>
                    <div class="col-md-6 col-lg-4"><?php include 'views/writing/topic_item_final.php'; ?></div>
                <?php endif; endforeach; ?>
            </div>
            <h4 class="section-title" style="border-color: #0984e3;">General Training</h4>
            <div class="row g-4">
                <?php foreach ($topics as $t): if(strpos($t['category'], 'IELTS General') !== false): ?>
                    <div class="col-md-6 col-lg-4"><?php include 'views/writing/topic_item_final.php'; ?></div>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>