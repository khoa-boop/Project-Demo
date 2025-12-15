<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm tra đầu vào - EngVerse</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        /* --- 1. ẨN HEADER/FOOTER --- */
        nav.navbar, header, footer, .footer { display: none !important; }

        /* --- 2. THEME VARS --- */
        :root { --primary: #6a62d2; --bg-body: #f3f4f6; --bg-card: #ffffff; --text-main: #2d3436; --border-color: #eee; }
        [data-theme="dark"] { --bg-body: #0f172a; --bg-card: #1e293b; --text-main: #e2e8f0; --primary: #8c85ff; --border-color: #334155; }
        
        body { background-color: var(--bg-body); color: var(--text-main); font-family: 'Be Vietnam Pro', sans-serif; min-height: 100vh; margin: 0; overflow-x: hidden; }

        /* WRAPPER */
        .page-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .quiz-container { width: 100%; max-width: 700px; }
        
        /* CARDS */
        .question-card { background: var(--bg-card); border-radius: 24px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); position: relative; overflow: hidden; display: none; animation: slideIn 0.4s ease; border: 1px solid var(--border-color); }
        .question-card.active { display: block; }
        
        /* PROGRESS */
        .progress-container { margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; }
        .progress-track { flex-grow: 1; height: 8px; background: #e0e0e0; border-radius: 10px; margin: 0 15px; position: relative; overflow: hidden; }
        .progress-fill { height: 100%; background: var(--primary); width: 10%; transition: width 0.5s ease; border-radius: 10px; }
        
        /* OPTIONS */
        .option-group { display: grid; gap: 15px; margin-top: 30px; }
        .option-item { position: relative; }
        .option-input { position: absolute; opacity: 0; }
        .option-label { display: flex; align-items: center; padding: 15px 20px; background: var(--bg-body); border: 2px solid transparent; border-radius: 16px; cursor: pointer; transition: 0.2s; font-weight: 600; }
        .option-label:hover { border-color: var(--primary); transform: translateX(5px); }
        .option-input:checked + .option-label { background: var(--primary); color: white; border-color: var(--primary); box-shadow: 0 5px 15px rgba(106, 98, 210, 0.3); }
        .circle-check { width: 24px; height: 24px; border: 2px solid rgba(0,0,0,0.2); border-radius: 50%; margin-right: 15px; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        [data-theme="dark"] .circle-check { border-color: rgba(255,255,255,0.3); }
        .option-input:checked + .option-label .circle-check { border-color: white; background: white; color: var(--primary); }
        .option-input:checked + .option-label .circle-check::after { content: '✓'; font-weight: bold; font-size: 14px; }

        /* BUTTONS */
        .btn-exit { position: fixed; top: 30px; left: 30px; background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-color); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-decoration: none; transition: 0.3s; z-index: 100; }
        .btn-exit:hover { transform: scale(1.1); background: var(--primary); color: white; border-color: var(--primary); }

        .theme-toggle-floating { position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 5px 20px rgba(0,0,0,0.15); z-index: 9999; font-size: 1.2rem; color: var(--text-main); transition: 0.3s; }
        .theme-toggle-floating:hover { transform: scale(1.1); border-color: var(--primary); color: var(--primary); }

        @keyframes slideIn { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
    </style>
</head>
<body>

<a href="index.php?page=home" class="btn-exit" title="Thoát kiểm tra">
    <i class="bi bi-arrow-left fs-4"></i>
</a>

<div class="theme-toggle-floating" id="floatingThemeBtn">
    <i class="bi bi-moon-stars-fill" id="floatingThemeIcon"></i>
</div>

<div class="page-wrapper">
    <div class="quiz-container">
        
        <?php if (!empty($questions) && is_array($questions)): ?>
            <div class="progress-container">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-rocket-takeoff-fill text-primary"></i>
                    <span class="fw-bold" style="font-family: 'Be Vietnam Pro', sans-serif; font-size: 1.2rem;">EngVerse</span>
                </div>
                
                <div class="progress-track"><div class="progress-fill" id="progressFill"></div></div>
                <span class="fw-bold small" style="color: var(--text-main); opacity: 0.7;"><span id="currIndex">1</span>/<?php echo count($questions); ?></span>
            </div>

            <form method="POST" id="quizForm">
                <?php foreach ($questions as $index => $q): ?>
                <div class="question-card <?php echo $index === 0 ? 'active' : ''; ?>" id="card-<?php echo $index; ?>">
                    <div class="mb-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2 rounded-pill">Câu hỏi <?php echo $index + 1; ?></span>
                        <h3 class="fw-bold mt-2" style="line-height: 1.4;"><?php echo htmlspecialchars($q['q']); ?></h3>
                    </div>
                    
                    <div class="option-group">
                        <?php 
                        // Kiểm tra nếu có options để tránh lỗi
                        if(isset($q['opts']) && is_array($q['opts'])): 
                            foreach ($q['opts'] as $opt): $optId = "q{$index}_" . md5($opt); 
                        ?>
                        <div class="option-item">
                            <input type="radio" class="option-input" name="q<?php echo $index; ?>" value="<?php echo $opt; ?>" id="<?php echo $optId; ?>" required onchange="enableNext(<?php echo $index; ?>)">
                            <label class="option-label" for="<?php echo $optId; ?>">
                                <div class="circle-check"></div>
                                <?php echo htmlspecialchars($opt); ?>
                            </label>
                        </div>
                        <?php 
                            endforeach; 
                        endif;
                        ?>
                    </div>

                    <div class="mt-5 text-end">
                        <?php if ($index < count($questions) - 1): ?>
                            <button type="button" id="btn-next-<?php echo $index; ?>" class="btn btn-primary rounded-pill px-5 py-3 fw-bold disabled" onclick="nextCard(<?php echo $index; ?>)">
                                Tiếp theo <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        <?php else: ?>
                            <button type="submit" name="submit_quiz" class="btn btn-success rounded-pill px-5 py-3 fw-bold shadow-lg">
                                Hoàn thành <i class="bi bi-check-circle-fill ms-2"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </form>
        
        <?php else: ?>
            <div class="text-center p-5 card shadow-sm">
                <i class="bi bi-exclamation-triangle text-warning display-1 mb-3"></i>
                <h3>Không tải được câu hỏi</h3>
                <p class="text-muted">Hệ thống đang bận hoặc có lỗi xảy ra. Vui lòng thử lại sau.</p>
                <a href="index.php?page=placement" class="btn btn-primary rounded-pill mt-3">Tải lại trang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function enableNext(idx) {
        const btn = document.getElementById('btn-next-' + idx);
        if(btn) btn.classList.remove('disabled');
    }

    function nextCard(idx) {
        document.getElementById('card-' + idx).classList.remove('active');
        document.getElementById('card-' + (idx + 1)).classList.add('active');
        
        // Tính phần trăm dựa trên tổng số câu hỏi thực tế
        const total = <?php echo !empty($questions) ? count($questions) : 10; ?>;
        const percent = ((idx + 2) / total) * 100;
        
        document.getElementById('progressFill').style.width = percent + '%';
        document.getElementById('currIndex').innerText = idx + 2;
    }

    (function() {
        const toggleBtn = document.getElementById('floatingThemeBtn');
        const themeIcon = document.getElementById('floatingThemeIcon');
        const htmlEl = document.documentElement;

        function updateIcon(theme) {
            if (theme === 'dark') {
                themeIcon.classList.remove('bi-moon-stars-fill');
                themeIcon.classList.add('bi-sun-fill');
            } else {
                themeIcon.classList.remove('bi-sun-fill');
                themeIcon.classList.add('bi-moon-stars-fill');
            }
        }

        const currentTheme = localStorage.getItem('theme') || 'light';
        updateIcon(currentTheme);

        toggleBtn.addEventListener('click', function() {
            const current = htmlEl.getAttribute('data-theme');
            const target = current === 'dark' ? 'light' : 'dark';
            htmlEl.setAttribute('data-theme', target);
            localStorage.setItem('theme', target);
            updateIcon(target);
        });
    })();
</script>

</body>
</html>