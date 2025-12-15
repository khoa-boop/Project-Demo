<?php
$questions = json_decode($test['questions'], true);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($test['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        /* --- DARK MODE VARIABLES --- */
        :root {
            --primary-color: #6a62d2;
            --bg-body: #f8f9fa;
            --bg-passage: #ffffff;
            --bg-question-area: #f9fafb;
            --bg-card: #ffffff;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --border-color: #e0e0e0;
            --text-passage: #2d3436; /* Chữ đậm cho nền sáng */
        }

        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-passage: #1e293b;
            --bg-question-area: #0f172a;
            --bg-card: #1e293b;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --text-passage: #e2e8f0; /* Chữ sáng cho nền tối */
        }

        body { 
            background: var(--bg-body); 
            height: 100vh; overflow: hidden; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            display: flex; flex-direction: column; 
            color: var(--text-main);
        }
        
        /* Header */
        .test-header {
            height: 60px; 
            background: var(--bg-passage); 
            border-bottom: 1px solid var(--border-color); 
            flex-shrink: 0;
            display: flex; align-items: center; justify-content: space-between; padding: 0 20px;
        }

        /* Layout */
        .split-container { flex: 1; display: flex; overflow: hidden; }
        
        /* --- [FIX QUAN TRỌNG] CỘT BÀI ĐỌC --- */
        .col-passage {
            flex: 1; padding: 40px; overflow-y: auto; 
            background: var(--bg-passage); 
            border-right: 1px solid var(--border-color);
            font-family: 'Merriweather', serif; 
            font-size: 1.1rem; 
            line-height: 1.8;
            /* Gán màu chữ */
            color: var(--text-passage) !important;
        }

        /* ÉP BUỘC MỌI THÀNH PHẦN CON BÊN TRONG PHẢI THEO MÀU THEME */
        .col-passage p, 
        .col-passage span, 
        .col-passage div, 
        .col-passage li, 
        .col-passage h1, .col-passage h2, .col-passage h3 {
            color: var(--text-passage) !important;
            background-color: transparent !important; /* Tránh bị background trắng của copy/paste */
        }

        .col-passage img { max-width: 100%; height: auto; border-radius: 12px; margin: 15px 0; display: block; margin-left: auto; margin-right: auto; }
        
        /* Cột Câu Hỏi */
        .col-questions { flex: 1; padding: 40px; overflow-y: auto; background: var(--bg-question-area); }
        
        .question-card {
            background: var(--bg-card); 
            border-radius: 16px; padding: 25px; margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
            border: 1px solid var(--border-color);
        }
        .q-num { color: var(--primary-color); font-weight: 800; margin-right: 5px; }
        
        .form-check-input:checked { background-color: var(--primary-color); border-color: var(--primary-color); }
        .form-check-label { cursor: pointer; padding: 5px 0; display: block; color: var(--text-main); }
        .form-check:hover .form-check-label { color: var(--primary-color); }

        /* Kết quả */
        .result-box {
            background: rgba(16, 185, 129, 0.1); color: #059669;
            padding: 15px; border-radius: 10px; margin-top: 15px; font-size: 0.95rem;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        [data-theme="dark"] .result-box { color: #34d399; } 

        .correct-answer { font-weight: bold; color: #059669; }
        .wrong-answer { color: #dc2626; text-decoration: line-through; margin-right: 5px; }
        
        .btn-exit {
            background: var(--bg-question-area); color: var(--text-main); border: 1px solid var(--border-color);
        }
        .btn-exit:hover { background: var(--primary-color); color: white; border-color: var(--primary-color); }
    </style>
</head>
<body>

<div class="test-header">
    <a href="index.php?page=reading&level=<?= htmlspecialchars($test['level']) ?>" class="btn btn-exit rounded-pill px-3 fw-bold btn-sm text-decoration-none">
        <i class="bi bi-arrow-left me-2"></i> Thoát
    </a>
    <span class="fw-bold text-uppercase small d-none d-md-block" style="color: var(--text-muted)"><?= htmlspecialchars($test['title']) ?></span>
    <div style="width: 80px;"></div>
</div>

<form method="POST" class="split-container">
    
    <div class="col-passage">
        <h2 class="fw-bold mb-4" style="font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-passage);"><?= htmlspecialchars($test['title']) ?></h2>
        
        <?= $test['passage'] ?> 
    </div>

    <div class="col-questions">
        <h5 class="fw-bold mb-4 ps-2 border-start border-4 border-primary" style="color: var(--text-main);">Câu hỏi</h5>

        <?php foreach ($questions as $i => $q): 
            $userAns = $_POST["q$i"] ?? null; 
            $isSubmitted = isset($_POST['submit_test']);
            
            $isCorrect = false;
            if ($isSubmitted && $userAns !== null) {
                $isCorrect = ((int)$userAns === (int)$q['correct']);
            }
        ?>
        <div class="question-card" style="border-color: <?= $isSubmitted ? ($isCorrect ? '#22c55e' : '#ef4444') : 'var(--border-color)' ?>">
            <p class="fw-bold mb-3"><span class="q-num"><?= ($i + 1) ?>.</span> <?= htmlspecialchars($q['question']) ?></p>

            <?php foreach ($q['options'] as $idx => $opt): 
                $isChecked = ($userAns !== null && (int)$userAns === $idx) ? 'checked' : '';
                $disabled = $isSubmitted ? 'disabled' : '';
            ?>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="q<?= $i ?>" value="<?= $idx ?>" id="q<?= $i ?>_<?= $idx ?>" <?= $isChecked ?> <?= $disabled ?>>
                <label class="form-check-label" for="q<?= $i ?>_<?= $idx ?>">
                    <?= htmlspecialchars($opt) ?>
                </label>
            </div>
            <?php endforeach; ?>

            <?php if ($isSubmitted): ?>
                <div class="result-box">
                    <?php if ($isCorrect): ?>
                        <div class="mb-1"><i class="bi bi-check-circle-fill me-1"></i> <strong>Chính xác!</strong></div>
                    <?php else: ?>
                        <div class="mb-1 text-danger"><i class="bi bi-x-circle-fill me-1"></i> <strong>Sai rồi!</strong></div>
                        <div class="mb-1">Đáp án đúng: <strong><?= htmlspecialchars($q['options'][$q['correct']]) ?></strong></div>
                    <?php endif; ?>
                    <hr style="opacity: 0.2; margin: 8px 0; border-color: currentColor;">
                    <small>💡 <?= htmlspecialchars($q['explanation']) ?></small>
                </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <div class="pb-5">
            <?php if (!isset($_POST['submit_test'])): ?>
                <button type="submit" name="submit_test" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm" style="background: var(--primary-color); border: none;">
                    Nộp bài & Xem kết quả
                </button>
            <?php else: 
                $score = 0;
                foreach ($questions as $i => $q) {
                    if (isset($_POST["q$i"]) && (int)$_POST["q$i"] === (int)$q['correct']) $score++;
                }
                $percent = round(($score / count($questions)) * 100);
            ?>
                <div class="card text-white text-center p-4 rounded-4 shadow-lg" style="background: #1e293b;">
                    <h3 class="fw-bold mb-1">Kết quả: <?= $score ?>/<?= count($questions) ?></h3>
                    <p class="mb-3 opacity-75"><?= $percent >= 80 ? 'Xuất sắc!' : 'Cố gắng lần sau nhé!' ?></p>
                    <a href="index.php?page=reading&level=<?= htmlspecialchars($test['level']) ?>" class="btn btn-light rounded-pill px-4 fw-bold text-dark">Làm bài khác</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>

</body>
</html>