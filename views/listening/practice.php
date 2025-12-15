<?php
// ... Logic PHP giữ nguyên ...
// Xử lý logic hiển thị
$isSubmitted = false;
$userText = '';
$percent = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputName = 'user_text_' . $ex['id'];
    $userText = $_POST[$inputName] ?? '';
    $isSubmitted = true;
    $clean = fn($s) => trim(strtolower(preg_replace('/[[:punct:]]/', '', $s)));
    $target = $clean($ex['transcript']);
    $input = $clean($userText);
    similar_text($target, $input, $percent);
    $percent = round($percent);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dictation Practice</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Fira+Code&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        /* --- ĐỊNH NGHĨA BIẾN MÀU SẮC --- */
        :root {
            --primary-color: #6a62d2;
            --bg-body: #f3f4f6;
            --bg-card: #ffffff;
            --text-main: #333333;
            --text-muted: #6c757d;
            --border-color: #e0e0e0;
            --textarea-bg: #ffffff;
            --result-bg: #f0fff4;
            --result-border: #bbf7d0;
            --progress-bg: #e0e0e0;
            --btn-light-bg: #ffffff;
            --btn-light-hover: #f8f9fa;
        }

        /* Chế độ tối */
        [data-theme="dark"] {
            --bg-body: #0f172a;       /* Nền body tối */
            --bg-card: #1e293b;       /* Nền card xanh đen */
            --text-main: #e2e8f0;     /* Chữ trắng xám */
            --text-muted: #94a3b8;    /* Chữ mờ sáng hơn */
            --border-color: #334155;  /* Viền tối */
            --textarea-bg: #0f172a;   /* Nền ô nhập liệu tối */
            --result-bg: rgba(22, 163, 74, 0.15); /* Nền kết quả xanh tối */
            --result-border: #166534;
            --progress-bg: #334155;
            --btn-light-bg: #1e293b;
            --btn-light-hover: #334155;
        }

        body { 
            background: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            min-height: 100vh; 
            display: flex; flex-direction: column; 
            color: var(--text-main);
            transition: background 0.3s, color 0.3s;
        }
        
        /* Header Sticky */
        .practice-header { 
            background: var(--bg-card); 
            border-bottom: 1px solid var(--border-color); 
            padding: 15px 30px; 
            display: flex; align-items: center; justify-content: space-between; 
            position: sticky; top: 0; z-index: 99; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        
        /* Progress Bar */
        .progress-bar-custom { 
            height: 8px; 
            background: var(--progress-bg); 
            border-radius: 10px; width: 200px; overflow: hidden; 
        }
        .progress-fill { 
            height: 100%; background: #6a62d2; 
            width: <?php echo (($currentIndex + 1) / $total) * 100; ?>; 
            transition: 0.3s; 
        }
        
        .main-container { 
            flex: 1; display: flex; align-items: center; justify-content: center; 
            padding: 40px 20px; 
        }
        
        .practice-card { 
            background: var(--bg-card); 
            width: 100%; max-width: 800px; 
            border-radius: 24px; padding: 40px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.05); 
            border: 1px solid var(--border-color);
        }
        
        .audio-wrapper { 
            background: var(--bg-body); 
            border-radius: 16px; padding: 20px; 
            text-align: center; margin-bottom: 30px; 
            border: 1px solid var(--border-color); 
        }
        audio { width: 100%; height: 40px; }
        
        /* Textarea tùy chỉnh */
        .custom-textarea { 
            width: 100%; min-height: 200px; 
            border: 2px solid var(--border-color); 
            border-radius: 16px; padding: 20px; 
            font-family: 'Fira Code', monospace; 
            font-size: 1.1rem; line-height: 1.8; 
            color: var(--text-main); 
            background: var(--textarea-bg); 
            transition: all 0.3s; resize: vertical; 
        }
        .custom-textarea:focus { 
            border-color: #6a62d2; 
            box-shadow: 0 0 0 5px rgba(106, 98, 210, 0.1); 
            outline: none; 
        }
        
        /* Nút Back & Close tùy chỉnh (Thay thế btn-light/btn-outline-secondary) */
        .btn-theme {
            background: var(--btn-light-bg);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            transition: 0.2s;
        }
        .btn-theme:hover {
            background: var(--btn-light-hover);
            color: var(--text-main);
            border-color: var(--primary-color);
        }

        .result-panel { 
            margin-top: 30px; padding: 20px; border-radius: 16px; 
            background: var(--result-bg); 
            border: 1px solid var(--result-border); 
            animation: fadeIn 0.5s; 
        }

        /* Result Badge */
        .badge-result {
            background: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            padding: 5px 10px; border-radius: 8px; font-size: 0.9rem;
        }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="practice-header">
    <a href="<?php echo $backLink; ?>" class="btn btn-theme rounded-pill px-3 fw-bold text-decoration-none">
        <i class="bi bi-arrow-left me-2"></i> Quay lại
    </a>
    
    <div class="d-flex align-items-center gap-3">
        <span class="fw-bold small d-none d-md-block" style="color: var(--text-muted)">
            Câu <?php echo $currentIndex + 1; ?>/<?php echo $total; ?>
        </span>
        <div class="progress-bar-custom"><div class="progress-fill"></div></div>
    </div>
    
    <a href="index.php?page=listening" class="btn btn-theme rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
        <i class="bi bi-x-lg"></i>
    </a>
</div>

<div class="main-container">
    <div class="practice-card">
        <h4 class="fw-bold mb-4 text-center"><?php echo htmlspecialchars($ex['title']); ?></h4>
        <div class="audio-wrapper">
            <audio controls><source src="<?php echo htmlspecialchars($ex['audio_url']); ?>" type="audio/mpeg"></audio>
        </div>

        <form method="POST" id="listeningForm">
            <label class="fw-bold small mb-2 ms-1" style="color: var(--text-muted)">NGHE VÀ CHÉP LẠI:</label>
            <textarea name="user_text_<?php echo $ex['id']; ?>" class="custom-textarea" placeholder="Gõ lại những gì bạn nghe được..." autofocus><?php echo htmlspecialchars($userText); ?></textarea>
            
            <?php if (!$isSubmitted): ?>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm" style="background: #6a62d2; border: none;">
                    <i class="bi bi-check-lg me-2"></i> Kiểm tra đáp án
                </button>
            </div>
            <?php endif; ?>
        </form>

        <?php if ($isSubmitted): ?>
        <div class="result-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold <?php echo $percent >= 80 ? 'text-success' : 'text-warning'; ?>">
                    <?php echo $percent >= 100 ? 'Tuyệt đối! 🎉' : ($percent >= 80 ? 'Rất tốt!' : 'Cố lên nhé!'); ?> 
                    <span class="badge-result ms-2"><?php echo $percent; ?>% chính xác</span>
                </h5>
            </div>
            <div class="p-3 rounded border" style="background: var(--bg-card); border-color: var(--border-color)!important;">
                <small class="fw-bold d-block mb-1" style="color: var(--text-muted)">ĐÁP ÁN ĐÚNG:</small>
                <div class="lh-lg" style="color: var(--text-main); font-family: 'Fira Code', monospace;">
                    <?php echo nl2br(htmlspecialchars($ex['transcript'])); ?>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const topicId = <?php echo $ex['id']; ?>;
                const score = <?php echo $percent; ?>;
                fetch('index.php?page=listening&action=submit', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ topic_id: topicId, score: score })
                }).then(res => console.log('Saved'));
            });
        </script>

        <div class="d-flex justify-content-between mt-4 pt-3 border-top" style="border-color: var(--border-color)!important;">
            <a href="<?php echo $prevLink; ?>" class="btn btn-theme rounded-pill px-4 <?php echo $currentIndex == 0 ? 'disabled' : ''; ?>">
                <i class="bi bi-arrow-left me-2"></i> Câu trước
            </a>
            <a href="<?php echo $nextLink; ?>" class="btn rounded-pill px-4 <?php echo $currentIndex == $total - 1 ? 'disabled' : ''; ?>" style="background: var(--text-main); color: var(--bg-card); border: none;">
                Câu tiếp theo <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        <?php endif; ?>
    </div>

    
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>