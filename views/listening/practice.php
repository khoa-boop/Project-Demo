<?php
// Kiểm tra dữ liệu đầu vào
$transcriptData = isset($ex['transcript']) ? $ex['transcript'] : '';
// Nếu không có transcript, dùng văn bản mặc định để test
if (empty($transcriptData)) {
    $transcriptData = "Hello, this is a test audio because the transcript is missing.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dictation Practice</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        /* --- VARIABLES --- */
        :root {
            --primary: #6a62d2; --primary-dark: #5851db;
            --bg-body: #f8f9fc; --bg-card: #ffffff;
            --text-main: #2d3748; --text-muted: #718096;
            --border: #e2e8f0; --input-bg: #ffffff;
            --player-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        [data-theme="dark"] {
            --bg-body: #0f172a; --bg-card: #1e293b;
            --text-main: #f1f5f9; --text-muted: #94a3b8;
            --border: #334155; --input-bg: #0f172a;
            --player-bg: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }

        body { background: var(--bg-body); font-family: 'Outfit', sans-serif; color: var(--text-main); min-height: 100vh; display: flex; flex-direction: column; }

        /* HEADER */
        .practice-header {
            background: var(--bg-card); border-bottom: 1px solid var(--border);
            padding: 0.8rem 1.5rem; position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        /* --- [UPDATED] COMPACT AI PLAYER --- */
        .ai-player-card {
            background: var(--player-bg);
            border-radius: 16px; /* Bo góc nhỏ hơn */
            padding: 1.5rem; /* Giảm padding */
            color: white; text-align: center;
            box-shadow: 0 10px 25px rgba(106, 98, 210, 0.2);
            position: relative;
            margin-bottom: 1.5rem;
            /* Đã loại bỏ animation background động */
        }

        /* Nút Play nhỏ gọn hơn */
        .btn-play-large {
            width: 60px; height: 60px; /* Kích thước nhỏ hơn */
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px); border: 2px solid rgba(255,255,255,0.5);
            color: white; font-size: 2rem; /* Icon nhỏ hơn */
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer; margin: 0 auto;
        }
        .btn-play-large:hover { background: white; color: var(--primary); transform: scale(1.05); box-shadow: 0 0 15px rgba(255,255,255,0.3); }
        .btn-play-large:active { transform: scale(0.95); }

        /* Sóng âm Visualizer */
        .visualizer {
            display: flex; justify-content: center; align-items: flex-end;
            height: 30px; /* Chiều cao tổng thể nhỏ hơn */
            gap: 4px; margin-top: 1rem; opacity: 0.5; transition: 0.3s;
        }
        .visualizer.active { opacity: 1; }
        .bar { width: 5px; background: white; border-radius: 4px; animation: bounce 0s infinite ease-in-out; }
        .visualizer.active .bar { animation-duration: 1s; }
        @keyframes bounce { 0%, 100% { height: 4px; } 50% { height: 25px; } }

        /* Nút chỉnh tốc độ */
        .speed-control {
            position: absolute; top: 15px; right: 15px;
        }
        .btn-speed {
            background: rgba(0,0,0,0.2); color: white; border: none; font-size: 0.75rem;
            padding: 4px 10px; border-radius: 20px; font-weight: 600;
        }
        .btn-speed:hover { background: rgba(0,0,0,0.4); color: white; }

        /* --- TEXT AREA --- */
        .practice-card { max-width: 800px; margin: 0 auto; width: 100%; padding: 20px; }
        
        .custom-textarea {
            width: 100%; min-height: 200px;
            background: var(--input-bg); color: var(--text-main);
            border: 2px solid var(--border); border-radius: 12px;
            padding: 15px; font-family: 'JetBrains Mono', monospace;
            font-size: 1rem; line-height: 1.8; resize: vertical;
            transition: 0.3s;
        }
        .custom-textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(106, 98, 210, 0.1); }

        /* --- RESULT --- */
        .result-box {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: 16px; padding: 20px; margin-top: 2rem;
            animation: slideUp 0.5s ease-out;
        }
        .score-badge { font-size: 2rem; font-weight: 800; color: var(--primary); }
        .diff-text { font-family: 'JetBrains Mono', monospace; line-height: 1.8; font-size: 0.95rem;}
        
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="practice-header">
    <a href="<?php echo $backLink; ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold border-0" style="background: var(--bg-body);">
        <i class="bi bi-arrow-left me-1"></i> Thoát
    </a>
    <div class="d-flex align-items-center gap-3">
        <div class="progress" style="width: 80px; height: 5px;">
            <div class="progress-bar bg-primary" style="width: <?php echo (($currentIndex + 1) / $total) * 100; ?>%"></div>
        </div>
        <small class="fw-bold text-muted"><?php echo $currentIndex + 1; ?>/<?php echo $total; ?></small>
    </div>
    <div style="width: 70px;"></div> </div>

<div class="container py-4 flex-grow-1">
    <div class="practice-card">
        
        <div class="text-center mb-3">
            <span class="badge bg-primary bg-opacity-10 text-primary mb-2 rounded-pill px-2 small">
                Level <?php echo htmlspecialchars($ex['level']); ?>
            </span>
            <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($ex['title']); ?></h4>
        </div>

        <div class="text-center mb-3 small fst-italic" style="color: var(--text-muted);">
            <i class="bi bi-headphones me-1"></i> Khuyến khích đeo tai nghe để có trải nghiệm nghe tốt nhất
        </div>

        <div class="ai-player-card">
            <div class="dropdown speed-control">
                <button class="btn btn-speed dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <span id="speedLabel">1.0x</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-1 rounded-3" style="font-size: 0.85rem;">
                    <li><button class="dropdown-item rounded-2" onclick="setSpeed(0.7)">0.7x (Chậm)</button></li>
                    <li><button class="dropdown-item rounded-2" onclick="setSpeed(0.9)">0.9x (Vừa)</button></li>
                    <li><button class="dropdown-item rounded-2 fw-bold" onclick="setSpeed(1.0)">1.0x (Chuẩn)</button></li>

                    
                </ul>
            </div>

            <div class="position-relative z-2">
                <button id="btnToggle" class="btn-play-large">
                    <i class="bi bi-play-fill ms-1"></i>
                </button>
                <div class="mt-2 small text-white-50 fst-italic" id="statusText" style="font-size: 0.8rem;">Bấm để nghe</div>
            </div>

            <div class="visualizer" id="visualizer">
                <div class="bar" style="height: 8px; animation-delay: 0.1s"></div>
                <div class="bar" style="height: 15px; animation-delay: 0.3s"></div>
                <div class="bar" style="height: 25px; animation-delay: 0.0s"></div>
                <div class="bar" style="height: 18px; animation-delay: 0.4s"></div>
                <div class="bar" style="height: 12px; animation-delay: 0.2s"></div>
                <div class="bar" style="height: 22px; animation-delay: 0.5s"></div>
                <div class="bar" style="height: 15px; animation-delay: 0.1s"></div>
            </div>
        </div>

        <form method="POST" id="listeningForm">
            <input type="hidden" name="user_text_<?php echo $ex['id']; ?>" id="realInput">
            
            <div class="mb-2 d-flex justify-content-between align-items-center px-1">
                <label class="fw-bold small text-muted" style="font-size: 0.8rem;"><i class="bi bi-headphones me-1"></i> Nghe và chép lại:</label>
                <span id="charCount" class="small text-muted" style="font-size: 0.8rem;">0 ký tự</span>
            </div>
            
            <textarea name="user_text_<?php echo $ex['id']; ?>" id="userTextarea" 
                      class="custom-textarea" 
                      placeholder="Gõ nội dung bạn nghe được vào đây..." 
                      spellcheck="false"
                      <?php echo $isSubmitted ? 'readonly' : ''; ?>><?php echo htmlspecialchars($userText); ?></textarea>

            <?php if (!$isSubmitted): ?>
            <div class="d-grid mt-3">
                <button type="submit" class="btn btn-primary rounded-pill fw-bold shadow-sm py-2">
                    <i class="bi bi-check2-circle me-2"></i> Nộp bài
                </button>
            </div>
            <?php endif; ?>
        </form>

        <?php if ($isSubmitted): ?>
        <div class="result-box">
            <div class="text-center mb-3">
                <div class="text-uppercase fw-bold small text-muted mb-1" style="font-size: 0.75rem;">Độ chính xác</div>
                <div class="score-badge"><?php echo $percent; ?>%</div>
                <div class="progress mt-2 mx-auto" style="height: 4px; width: 120px; background: #e2e8f0;">
                    <div class="progress-bar <?php echo $percent >= 80 ? 'bg-success' : 'bg-warning'; ?>" style="width: <?php echo $percent; ?>%"></div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <h6 class="fw-bold text-muted mb-1 small text-uppercase" style="font-size: 0.75rem;">Bài làm của bạn:</h6>
                    <div class="p-2 rounded bg-body border diff-text">
                        <?php echo nl2br(htmlspecialchars($userText)); ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-success mb-1 small text-uppercase" style="font-size: 0.75rem;"><i class="bi bi-check-all me-1"></i> Đáp án chuẩn:</h6>
                    <div class="p-2 rounded bg-success bg-opacity-10 border border-success border-opacity-25 diff-text text-success-emphasis">
                        <?php echo nl2br(htmlspecialchars($ex['transcript'])); ?>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                <a href="<?php echo $prevLink; ?>" class="btn btn-light btn-sm rounded-pill fw-bold <?php echo $currentIndex == 0 ? 'disabled' : ''; ?>">
                    <i class="bi bi-arrow-left"></i> Trước
                </a>
                
                <?php if ($currentIndex < $total - 1): ?>
                    <a href="<?php echo $nextLink; ?>" class="btn btn-dark btn-sm rounded-pill fw-bold px-3">
                        Tiếp theo <i class="bi bi-arrow-right"></i>
                    </a>
                <?php else: ?>
                    <a href="<?php echo $backLink; ?>" class="btn btn-success btn-sm rounded-pill fw-bold px-3">
                        Hoàn thành <i class="bi bi-flag-fill"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // UI Elements
    const btnToggle = document.getElementById('btnToggle');
    const visualizer = document.getElementById('visualizer');
    const statusText = document.getElementById('statusText');
    const speedLabel = document.getElementById('speedLabel');
    const textarea = document.getElementById('userTextarea');
    const charCount = document.getElementById('charCount');

    // Data
    const textToRead = <?php echo json_encode($transcriptData); ?>;
    const synth = window.speechSynthesis;
    let utterance = null;
    let currentSpeed = 1.0;
    let isPlaying = false;
    let selectedVoice = null;

    // 1. Tải giọng đọc
    function loadVoices() {
        const voices = synth.getVoices();
        if (voices.length > 0) {
            selectedVoice = voices.find(v => v.name.includes('Google US English')) || 
                            voices.find(v => v.name.includes('Microsoft Zira')) || 
                            voices.find(v => v.lang.startsWith('en'));
        }
    }
    loadVoices();
    if (speechSynthesis.onvoiceschanged !== undefined) {
        speechSynthesis.onvoiceschanged = loadVoices;
    }

    // 2. Hàm Toggle Play/Pause
    btnToggle.addEventListener('click', () => {
        if (!textToRead) return alert("Không có nội dung để đọc.");

        if (synth.speaking) {
            if (synth.paused) {
                synth.resume();
                setPlayingState(true);
            } else {
                synth.pause();
                setPlayingState(false);
            }
        } else {
            startSpeaking();
        }
    });

    function startSpeaking() {
        synth.cancel(); 
        utterance = new SpeechSynthesisUtterance(textToRead);
        utterance.lang = 'en-US';
        utterance.rate = currentSpeed;
        if (selectedVoice) utterance.voice = selectedVoice;

        utterance.onstart = () => setPlayingState(true);
        utterance.onend = () => setPlayingState(false, true); 
        utterance.onerror = () => setPlayingState(false, true);

        synth.speak(utterance);
    }

    // 3. Cập nhật UI
    function setPlayingState(playing, reset = false) {
        isPlaying = playing;
        if (playing) {
            btnToggle.innerHTML = '<i class="bi bi-pause-fill ms-1"></i>';
            visualizer.classList.add('active');
            statusText.innerText = "Đang đọc...";
        } else {
            btnToggle.innerHTML = '<i class="bi bi-play-fill ms-1"></i>';
            visualizer.classList.remove('active');
            statusText.innerText = reset ? "Bấm để nghe" : "Tạm dừng";
        }
    }

    // 4. Chỉnh tốc độ
    window.setSpeed = function(rate) {
        currentSpeed = rate;
        speedLabel.innerText = rate + 'x';
        if (synth.speaking) {
            synth.cancel();
            startSpeaking();
        }
    };

    // 5. Đếm ký tự
    if(textarea) {
        textarea.addEventListener('input', function() {
            charCount.innerText = this.value.length + ' ký tự';
        });
    }
    window.onbeforeunload = () => synth.cancel();
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>