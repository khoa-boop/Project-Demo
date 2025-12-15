<?php
// Mặc định level nếu không tìm thấy trong session
$displayLevel = isset($latestUserLevel) ? $latestUserLevel : 'Intermediate';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Writing Practice - EngVerse</title>
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Noto+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- CORE VARIABLES --- */
        :root {
            --bg-body: #fdf6f0; --bg-card: #ffffff; --text-main: #2d3436; --text-muted: #636e72;
            --border-color: #eee; --bg-question: #f8f9fa; --textarea-bg: transparent; --textarea-color: #333; --accent-color: #ff9f43;
        }
        [data-theme="dark"] {
            --bg-body: #0f172a; --bg-card: #1e293b; --text-main: #e2e8f0; --text-muted: #94a3b8;
            --border-color: #334155; --bg-question: #0f172a; --textarea-bg: #1e293b; --textarea-color: #e2e8f0; --accent-color: #f39c12;
        }
        body { background: var(--bg-body); min-height: 100vh; font-family: 'Noto Sans', sans-serif; color: var(--text-main); overflow-x: hidden; }
        
        /* --- COMPONENTS --- */
        .question-panel, .editor-panel { background: var(--bg-card); border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid var(--border-color); }
        .question-panel { height: 85vh; overflow-y: auto; position: sticky; top: 20px; }
        .editor-panel { min-height: 85vh; display: flex; flex-direction: column; }
        .task-badge { background: #ffeaa7; color: #d35400; padding: 5px 15px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; display: inline-block; margin-bottom: 15px; }
        .target-badge { background: #ffeaa7; color: #2d3436; padding: 8px 16px; border-radius: 20px; font-weight: 700; font-size: 0.9rem; border: 1px solid #fab1a0; display: inline-flex; align-items: center; gap: 5px; }
        .question-text-box { background: var(--bg-question); padding: 20px; border-radius: 12px; border: 1px solid var(--border-color); color: var(--text-main); font-size: 1.1rem; line-height: 1.8; }
        textarea.essay-input { width: 100%; flex-grow: 1; border: none; outline: none; resize: none; font-size: 1.1rem; line-height: 1.8; color: var(--textarea-color); font-family: 'Georgia', serif; background: var(--textarea-bg); }
        textarea.essay-input::placeholder { color: var(--text-muted); font-style: italic; opacity: 0.7; }
        .submit-btn { background: linear-gradient(135deg, #ff9f43, #ff6b6b); border: none; color: white; padding: 10px 30px; border-radius: 30px; font-weight: 700; box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3); transition: all 0.3s; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(255, 107, 107, 0.4); }
        .btn-back-light { background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-color); }
        .btn-back-light:hover { border-color: var(--accent-color); color: var(--accent-color); }
        .ai-loading { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: var(--bg-card); opacity: 0.95; z-index: 9999; display: none; flex-direction: column; align-items: center; justify-content: center; }

        /* --- NEW RESULT DESIGN --- */
        #resultArea { margin-top: 40px; display: none; }
        .result-container { animation: slideUp 0.5s ease-out; }
        
        .score-card { background: var(--bg-card); border-radius: 16px; padding: 25px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; align-items: center; gap: 30px; }
        .score-circle { width: 100px; height: 100px; border-radius: 50%; background: conic-gradient(var(--accent-color) var(--percent), #f1f2f6 0deg); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .score-inner { width: 85px; height: 85px; background: var(--bg-card); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .score-val { font-size: 2rem; font-weight: 800; color: var(--accent-color); line-height: 1; font-family: 'Outfit', sans-serif; }
        .score-label { font-size: 0.7rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; }
        
        /* [UPDATED] CRITERIA GRID FIX ALIGNMENT */
        .criteria-grid {
            flex-grow: 1;
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 cột đều nhau */
            gap: 12px;
        }
        .criteria-item { 
            background: var(--bg-body); 
            border-radius: 12px; 
            border: 1px solid var(--border-color);
            padding: 15px 5px;
            text-align: center;
            /* Flexbox để căn đều chiều cao */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }
        .crit-label { 
            font-size: 0.7rem; 
            color: var(--text-muted); 
            font-weight: 700; 
            text-transform: uppercase; 
            line-height: 1.3;
            margin-bottom: 8px;
            /* Cố định chiều cao tối thiểu cho label để điểm số thẳng hàng */
            min-height: 32px;
            display: flex; align-items: center; justify-content: center;
        }
        .crit-score { font-size: 1.6rem; font-weight: 800; color: var(--text-main); font-family: 'Outfit', sans-serif; line-height: 1; }

        .feedback-card { background: var(--bg-card); border-radius: 16px; padding: 25px; border: 1px solid var(--border-color); border-left: 5px solid #3498db; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .section-title { font-family: 'Outfit', sans-serif; font-size: 1.2rem; font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .text-content { font-size: 1rem; line-height: 1.7; color: var(--text-main); }

        .improved-card { background: var(--bg-card); border-radius: 16px; padding: 25px; border: 1px solid var(--border-color); border-left: 5px solid #2ecc71; box-shadow: 0 4px 20px rgba(46, 204, 113, 0.1); position: relative; }
        .improved-content { background: rgba(46, 204, 113, 0.05); padding: 20px; border-radius: 12px; font-family: 'Georgia', serif; font-size: 1.05rem; line-height: 1.8; color: var(--text-main); white-space: pre-wrap; border: 1px solid rgba(46, 204, 113, 0.2); }

        /* [NEW] MISTAKES STYLES */
        .mistake-card { background: #fff5f5; border-left: 5px solid #ff6b6b; border-radius: 12px; padding: 15px; margin-bottom: 10px; }
        .mistake-original { text-decoration: line-through; color: #e74c3c; font-weight: 600; }
        .mistake-arrow { margin: 0 10px; color: #95a5a6; }
        .mistake-fixed { color: #2ecc71; font-weight: 700; }
        .mistake-explain { display: block; margin-top: 5px; font-size: 0.9rem; color: #7f8c8d; font-style: italic; }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 768px) { 
            .score-card { flex-direction: column; text-align: center; } 
            .criteria-grid { grid-template-columns: repeat(2, 1fr); } 
        }
    </style>
</head>
<body>

<div style="height: 80px;"></div>

<div class="container-fluid px-lg-5 px-3 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index.php?page=writing" class="btn btn-back-light rounded-pill px-3 fw-bold shadow-sm text-decoration-none">
            <i class="bi bi-arrow-left"></i> Thư viện Writing
        </a>
        <div class="target-badge shadow-sm"><i class="bi bi-crosshair"></i> Target: <?php echo htmlspecialchars($displayLevel); ?></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="question-panel">
                <span class="task-badge"><?php echo htmlspecialchars($topic['task_type'] ?? 'Writing Task'); ?></span>
                <h3 class="fw-bold mb-4" style="font-family: 'Outfit', sans-serif; color: var(--text-main);"><?php echo htmlspecialchars($topic['title']); ?></h3>
                <?php if(!empty($topic['image_url'])): ?>
                    <div class="mb-4 text-center"><img src="<?php echo htmlspecialchars($topic['image_url']); ?>" class="img-fluid rounded border shadow-sm w-100" style="max-height: 400px; object-fit: contain; background: white;"></div>
                <?php endif; ?>
                <div class="question-text-box rounded mb-4"><?php echo nl2br(htmlspecialchars($topic['question'])); ?></div>
                <div class="p-3 border rounded small" style="background: var(--bg-body); color: var(--text-muted); border-color: var(--border-color)!important;">
                    <i class="bi bi-info-circle-fill text-info"></i> <strong>Tip:</strong> Hãy dành 5 phút lập dàn ý trước khi viết.
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <form id="writingForm" class="editor-panel">
                <input type="hidden" id="topicId" value="<?php echo $topic['id']; ?>">
                
                <input type="hidden" id="topicType" value="<?php echo htmlspecialchars($topic['task_type'] ?? 'Task 2'); ?>">
                <input type="hidden" id="topicQuestion" value="<?php echo htmlspecialchars($topic['question']); ?>">

                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom" style="border-color: var(--border-color)!important;">
                    <div class="fw-bold" style="color: var(--text-muted);"><i class="bi bi-pencil-fill me-2"></i>Editor</div>
                    <div class="fw-bold text-danger px-3 py-1 rounded" style="background: var(--bg-body);">
                        <i class="bi bi-stopwatch"></i> <span id="timer">40:00</span>
                    </div>
                </div>
                <textarea id="essayContent" class="essay-input" placeholder="Start typing your essay here..."></textarea>
                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3" style="border-color: var(--border-color)!important;">
                    <div class="small" style="color: var(--text-muted);">
                        <span class="me-3"><i class="bi bi-type"></i> <strong id="wordCount">0</strong> words</span>
                    </div>
                    <button type="submit" class="submit-btn"><i class="bi bi-send-check-fill me-2"></i> Submit & Check</button>
                </div>
            </form>
            <div id="resultArea"></div>
        </div>
    </div>
</div>

<div class="ai-loading" id="aiLoading">
    <div class="spinner-border text-warning" style="width: 4rem; height: 4rem;"></div>
    <h3 class="mt-3 fw-bold" style="color: var(--text-main);">AI đang chấm bài...</h3>
    <p class="fs-5" style="color: var(--text-muted);">Tiêu chuẩn đánh giá: <strong><?php echo htmlspecialchars($displayLevel); ?></strong></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/writing.js?v=<?php echo time(); ?>"></script>
</body>
</html>