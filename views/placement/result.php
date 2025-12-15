<?php
// 1. LẤY DỮ LIỆU
$score = $_SESSION['placement_score'] ?? 0;
$level = $_SESSION['placement_level'] ?? 'A1';
$total = $_SESSION['placement_total'] ?? 40;
$detail = $_SESSION['placement_detail'] ?? ['reading'=>0, 'listening'=>0, 'writing'=>0, 'speaking'=>0];

$percent = ($total > 0) ? ($score / $total) * 100 : 0;

// 2. LOGIC PHÂN TÍCH CHI TIẾT (MỚI)
$analysis = [
    'strengths' => [],
    'improvements' => []
];

// Định nghĩa lời khuyên cho từng kỹ năng
$adviceDict = [
    'reading' => [
        'high' => "Khả năng đọc hiểu rất tốt, vốn từ vựng phong phú.",
        'low' => "Cần trau dồi thêm từ vựng và kỹ năng Skimming/Scanning."
    ],
    'listening' => [
        'high' => "Kỹ năng nghe nhạy bén, nắm bắt thông tin chính xác.",
        'low' => "Hãy luyện nghe chép chính tả và xem phim không phụ đề nhiều hơn."
    ],
    'writing' => [
        'high' => "Văn phong mạch lạc, cấu trúc ngữ pháp chặt chẽ.",
        'low' => "Cần chú ý hơn về cấu trúc câu và sự liên kết giữa các đoạn."
    ],
    'speaking' => [
        'high' => "Phản xạ giao tiếp tự nhiên, phát âm rõ ràng.",
        'low' => "Cần tự tin hơn và luyện phát âm (Intonation) hàng ngày."
    ]
];

// Phân loại điểm số
foreach ($detail as $skill => $point) {
    // Nếu điểm >= 8/10 (hoặc 80%) -> Là điểm mạnh
    if ($point >= 7.5) {
        $analysis['strengths'][] = [
            'skill' => ucfirst($skill),
            'msg' => $adviceDict[$skill]['high']
        ];
    } else {
        // Ngược lại -> Cần cải thiện
        $analysis['improvements'][] = [
            'skill' => ucfirst($skill),
            'msg' => $adviceDict[$skill]['low']
        ];
    }
}

// 3. LOGIC LEVEL CHUNG
$feedback = [];
switch ($level) {
    case 'C1': $feedback = ['title' => "Xuất Sắc! 🏆", 'msg' => "Bạn đã đạt trình độ cao cấp.", 'color' => "#6a62d2"]; break;
    case 'B2': $feedback = ['title' => "Rất Tốt! 🎉", 'msg' => "Bạn giao tiếp tự nhiên và trôi chảy.", 'color' => "#00b894"]; break;
    case 'B1': $feedback = ['title' => "Khá Tốt! 👍", 'msg' => "Nền tảng vững chắc cho giao tiếp.", 'color' => "#0984e3"]; break;
    case 'A2': $feedback = ['title' => "Tiến Bộ! 🌱", 'msg' => "Bạn đã nắm được căn bản.", 'color' => "#fdcb6e"]; break;
    default:   $feedback = ['title' => "Khởi Động! 🚀", 'msg' => "Hành trình vạn dặm bắt đầu từ đây.", 'color' => "#ff7675"]; break;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả chi tiết - EngVerse</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Outfit:wght@400;700;800&family=Be+Vietnam+Pro:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        nav.navbar, header, footer, .footer { display: none !important; }
        :root { --primary: <?php echo $feedback['color']; ?>; --bg-body: #f3f4f6; --bg-card: #ffffff; }
        
        body { background-color: var(--bg-body); font-family: 'Be Vietnam Pro', sans-serif; min-height: 100vh; padding: 40px 20px; }

        .container-custom { max-width: 900px; margin: 0 auto; display: flex; gap: 30px; flex-wrap: wrap; justify-content: center; }
        
        /* CỘT TRÁI: TỔNG QUAN */
        .result-card { 
            flex: 1; min-width: 350px; background: var(--bg-card); border-radius: 24px; 
            padding: 40px 30px; text-align: center; box-shadow: 0 15px 50px rgba(0,0,0,0.08); 
            height: fit-content; animation: slideInLeft 0.6s ease;
        }

        /* CỘT PHẢI: PHÂN TÍCH CHI TIẾT */
        .analysis-card {
            flex: 1; min-width: 350px; background: var(--bg-card); border-radius: 24px;
            padding: 30px; box-shadow: 0 15px 50px rgba(0,0,0,0.08);
            animation: slideInRight 0.6s ease;
        }

        /* TYPOGRAPHY */
        .greeting-title {
            font-family: 'Patrick Hand', cursive; font-size: 3.5rem; 
            color: var(--primary); margin-bottom: 5px; line-height: 1.1;
        }
        
        .score-circle { 
            width: 140px; height: 140px; border-radius: 50%; margin: 0 auto 20px; 
            background: conic-gradient(var(--primary) <?php echo $percent * 3.6; ?>deg, #eee 0deg); 
            display: flex; align-items: center; justify-content: center; 
        }
        .score-inner { 
            width: 115px; height: 115px; background: var(--bg-card); border-radius: 50%; 
            display: flex; flex-direction: column; align-items: center; justify-content: center; 
        }
        .level-value { font-family: 'Outfit', sans-serif; font-size: 2.8rem; font-weight: 800; color: var(--primary); line-height: 1; }

        /* BẢNG ĐIỂM NHỎ */
        .mini-score-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin: 25px 0; }
        .mini-item { background: #f8f9fa; padding: 15px; border-radius: 12px; border: 1px solid #eee; }
        .mini-label { font-size: 0.85rem; color: #666; font-weight: 600; display: block; margin-bottom: 5px; }
        .mini-value { font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 700; color: #333; }

        /* PHÂN TÍCH BOX */
        .advice-box { margin-bottom: 25px; }
        .advice-title { font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; font-size: 1.1rem; }
        .advice-list { list-style: none; padding: 0; }
        .advice-item { 
            background: #fff; border-left: 4px solid #ccc; padding: 12px 15px; 
            margin-bottom: 10px; border-radius: 0 8px 8px 0; font-size: 0.95rem; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.03); 
        }
        
        .advice-item.good { border-color: #00b894; background: #e6fffa; }
        .advice-item.bad { border-color: #ff7675; background: #fff5f5; }

        /* NÚT */
        .btn-primary-custom { 
            background: var(--primary); border: 2px solid var(--primary); color: white; 
            padding: 12px 30px; border-radius: 50px; font-weight: 700; width: 100%; 
            display: block; text-decoration: none; transition: 0.3s;
        }
        .btn-primary-custom:hover { background: white; color: var(--primary) !important; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .btn-outline-custom { 
            background: transparent; border: 2px solid #eee; color: #666; 
            padding: 12px 30px; border-radius: 50px; font-weight: 600; width: 100%; 
            display: block; text-decoration: none; transition: 0.3s; 
        }
        .btn-outline-custom:hover { background: #f8f9fa; border-color: #ddd; color: #333; }

        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>

<div class="container-custom">
    
    <div class="result-card">
        <div class="score-circle">
            <div class="score-inner">
                <span style="font-size: 0.7rem; font-weight: 700; color:#999; letter-spacing: 1px;">LEVEL</span>
                <span class="level-value"><?php echo $level; ?></span>
            </div>
        </div>
        
        <h2 class="greeting-title"><?php echo $feedback['title']; ?></h2>
        <p class="text-muted mb-4"><?php echo $feedback['msg']; ?></p>

        <div class="mini-score-grid">
            <div class="mini-item">
                <span class="mini-label"><i class="bi bi-book text-info"></i> Reading</span>
                <span class="mini-value"><?php echo $detail['reading']; ?>/10</span>
            </div>
            <div class="mini-item">
                <span class="mini-label"><i class="bi bi-headphones text-warning"></i> Listening</span>
                <span class="mini-value"><?php echo $detail['listening']; ?>/10</span>
            </div>
            <div class="mini-item">
                <span class="mini-label"><i class="bi bi-pencil text-success"></i> Writing</span>
                <span class="mini-value"><?php echo $detail['writing']; ?>/10</span>
            </div>
            <div class="mini-item">
                <span class="mini-label"><i class="bi bi-mic text-danger"></i> Speaking</span>
                <span class="mini-value"><?php echo $detail['speaking']; ?>/10</span>
            </div>
        </div>

        <div class="d-grid gap-3">
            <a href="index.php?page=home" class="btn btn-primary-custom">
                BẮT ĐẦU LỘ TRÌNH <?php echo $level; ?> <i class="bi bi-arrow-right ms-2"></i>
            </a>
            <a href="index.php?page=home" class="btn btn-outline-custom">Về trang chủ</a>
        </div>
    </div>

    <div class="analysis-card">
        <h4 class="fw-bold mb-4 text-dark" style="font-family: 'Outfit', sans-serif;">
            <i class="bi bi-clipboard-data-fill me-2 text-primary"></i> Phân Tích & Lời Khuyên
        </h4>

        <?php if (!empty($analysis['strengths'])): ?>
        <div class="advice-box">
            <div class="advice-title text-success">
                <i class="bi bi-check-circle-fill"></i> Điểm Mạnh Của Bạn
            </div>
            <ul class="advice-list">
                <?php foreach ($analysis['strengths'] as $item): ?>
                    <li class="advice-item good">
                        <strong><?php echo $item['skill']; ?>:</strong> <?php echo $item['msg']; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (!empty($analysis['improvements'])): ?>
        <div class="advice-box">
            <div class="advice-title text-danger">
                <i class="bi bi-exclamation-circle-fill"></i> Cần Cải Thiện Thêm
            </div>
            <ul class="advice-list">
                <?php foreach ($analysis['improvements'] as $item): ?>
                    <li class="advice-item bad">
                        <strong><?php echo $item['skill']; ?>:</strong> <?php echo $item['msg']; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="mt-4 pt-3 border-top">
            <small class="text-muted fw-bold text-uppercase">Mục tiêu tiếp theo</small>
            <p class="mt-2 text-dark">
                Để nâng band điểm lên <strong><?php echo ($level == 'A1' ? 'A2' : ($level == 'A2' ? 'B1' : ($level == 'B1' ? 'B2' : 'C1'))); ?></strong>, 
                bạn cần dành khoảng <strong>150 - 200 giờ</strong> học tập tập trung vào các kỹ năng còn yếu ở trên.
            </p>
        </div>
    </div>

</div>

</body>
</html>