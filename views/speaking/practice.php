<?php
$questionsList = json_decode($topic['question'], true);
if (!is_array($questionsList)) $questionsList = [$topic['question']];
$displayLevel = isset($latestUserLevel) ? $latestUserLevel : 'Intermediate';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speaking Practice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=Noto+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        /* --- CẤU HÌNH THEME --- */
        :root {
            --primary-gradient: linear-gradient(135deg, #6a62d2, #8e44ad);
            --body-gradient: linear-gradient(-45deg, #f3f0fc, #eef2ff, #e6dee9, #f4f7f6);
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.6);
            --text-main: #2d3436;
            --text-muted: #6c757d;
            --bg-card-inner: rgba(255, 255, 255, 0.6);
            --q-item-hover: #f8f9fa;
            --q-item-active-bg: #ffffff;
            --bg-visualizer: rgba(0,0,0,0.03);
            --loader-bg: rgba(255,255,255,0.98);
            --note-color: #636e72; /* Màu chữ note ở chế độ sáng */
        }

        [data-theme="dark"] {
            --body-gradient: linear-gradient(-45deg, #0f172a, #1e293b, #334155, #0f172a);
            --glass-bg: rgba(30, 41, 59, 0.85); 
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --bg-card-inner: rgba(15, 23, 42, 0.5);
            --q-item-hover: rgba(255,255,255,0.05);
            --q-item-active-bg: rgba(255,255,255,0.1);
            --bg-visualizer: rgba(255,255,255,0.05);
            --loader-bg: rgba(15, 23, 42, 0.98);
            --note-color: #bdc3c7; /* Màu chữ note ở chế độ tối */
        }

        body { 
            background: var(--body-gradient); 
            background-size: 400% 400%; 
            animation: gradientBG 15s ease infinite; 
            min-height: 100vh; padding-top: 20px; 
            font-family: 'Noto Sans', sans-serif;
            color: var(--text-main);
        }
        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

        /* Glass Card */
        .glass-card { 
            background: var(--glass-bg); 
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-radius: 24px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
            overflow: hidden; 
            border: 1px solid var(--glass-border); 
        }
        
        /* Question List */
        .card-header-custom {
            padding: 1.5rem; border-bottom: 1px solid var(--glass-border);
            background: var(--bg-card-inner);
        }

        .q-item { 
            padding: 16px 20px; border-radius: 16px; cursor: pointer; 
            border: 1px solid transparent; transition: 0.2s; 
            color: var(--text-muted); font-weight: 600;
        }
        .q-item:hover { background: var(--q-item-hover); color: var(--text-main); }
        .q-item.active { 
            background: var(--q-item-active-bg); 
            border-color: var(--primary-color); 
            box-shadow: 0 4px 15px rgba(106, 98, 210, 0.15); 
            color: var(--primary-color); font-weight: 800; 
        }
        
        /* Recording UI */
        .record-btn { width: 90px; height: 90px; border-radius: 50%; background: #ff4757; color: white; border: none; font-size: 2rem; position: relative; z-index: 2; transition: 0.3s; box-shadow: 0 10px 25px rgba(255, 71, 87, 0.4); display: flex; align-items: center; justify-content: center; }
        .record-btn:hover { transform: scale(1.05); }
        .record-btn.recording { background: var(--glass-bg); color: #ff4757; border: 2px solid #ff4757; animation: pulse 1.5s infinite; }
        .record-container { display: flex; justify-content: center; align-items: center; height: 120px; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.4); } 70% { box-shadow: 0 0 0 20px rgba(255, 71, 87, 0); } 100% { box-shadow: 0 0 0 0 rgba(255, 71, 87, 0); } }

        /* LOADING SCREEN */
        .ai-processing {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: var(--loader-bg); z-index: 9999;
            flex-direction: column; align-items: center; justify-content: center;
            color: var(--text-main);
        }
        .spinner-audio {
            width: 60px; height: 60px; border: 5px solid rgba(106, 98, 210, 0.3);
            border-top: 5px solid #6a62d2; border-radius: 50%;
            animation: spin 1s linear infinite; 
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Buttons & Utility */
        .btn-theme-light { background: var(--glass-bg); color: var(--text-main); border: 1px solid var(--glass-border); }
        .btn-theme-light:hover { background: var(--primary-color); color: white; border-color: var(--primary-color); }
        
        #audioPreviewContainer {
            background: var(--bg-card-inner); border: 1px solid var(--glass-border); color: var(--text-main);
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index.php?page=speaking" class="btn btn-theme-light rounded-pill px-3 fw-bold shadow-sm text-decoration-none">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
        <div class="text-end">
            <span class="badge bg-warning text-dark shadow-sm px-3 py-2 rounded-pill border me-1">
                <i class="bi bi-crosshair"></i> Target: <?php echo htmlspecialchars($displayLevel); ?>
            </span>
            <span class="badge bg-primary shadow-sm px-3 py-2 rounded-pill ms-2"><?php echo $topic['part']; ?></span>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-lg-4">
            <div class="glass-card mb-3"> <div class="card-header-custom">
                    <h5 class="fw-bold mb-1" style="color: #6a62d2;"><?php echo htmlspecialchars($topic['title']); ?></h5>
                    <small style="color: var(--text-muted)">Chọn câu hỏi để luyện tập</small>
                </div>
                <div class="p-3" id="questionList" style="max-height: 500px; overflow-y: auto;">
                    <?php foreach ($questionsList as $index => $q): ?>
                        <div class="q-item <?php echo $index === 0 ? 'active' : ''; ?>" onclick="selectQuestion(<?php echo $index; ?>)">
                            Question <?php echo $index + 1; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="text-left px-2 py-2 small fst-italic" style="color: var(--note-color);">
                <i class="bi bi-headphones me-1"></i> Khuyến khích đeo tai nghe để có kết quả thu âm tốt nhất
            </div>
        </div>

        <div class="col-lg-8">
            <div class="glass-card p-5 text-center">
                <input type="hidden" id="topicIdInput" value="<?php echo $topic['id']; ?>">

                <input type="hidden" id="currentQuestionContent" value="<?php echo htmlspecialchars($questionsList[0]); ?>">

                <div id="displayQuestion" class="h3 fw-bold mb-4" style="color: var(--text-main);"><?php echo $questionsList[0]; ?></div>
                
                <div class="h2 fw-bold mb-4" id="timer" style="font-family: monospace; color: var(--text-muted);">00:00</div>
                
                <canvas id="visualizer" style="width: 100%; height: 100px; background: var(--bg-visualizer); border-radius: 20px; margin-bottom: 30px;"></canvas>

                <div class="record-container" id="recordContainer">
                    <button id="recordButton" class="record-btn"><i class="bi bi-mic-fill"></i></button>
                </div>
                <p class="mt-3 fw-bold" id="statusText" style="color: var(--text-muted);">Nhấn Mic để bắt đầu nói</p>

                <div id="audioPreviewContainer" class="d-none mt-4 p-4 rounded-4 shadow-sm">
                    <h6 class="text-start fw-bold mb-3"><i class="bi bi-volume-up"></i> Nghe lại bài nói:</h6>
                    <audio id="audioPlayback" controls class="w-100 mb-3"></audio>
                    <div class="d-flex justify-content-center gap-3">
                        <button id="retryButton" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" style="color: var(--text-main); border-color: var(--glass-border);">Thu lại</button>
                        <button id="submitButton" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-stars"></i> Chấm điểm
                        </button>
                    </div>
                </div>

                <div id="resultArea" class="mt-4 text-start"></div>
            </div>
        </div>
    </div>
</div>

<div class="ai-processing" id="aiProcessing">
    <div class="spinner-audio mb-4"></div>
    <h3 class="fw-bold">AI đang phân tích giọng nói...</h3>
    <p style="color: var(--text-muted);">Đang kiểm tra phát âm, ngữ điệu và từ vựng.</p>
</div>

<script>
    const allQuestions = <?php echo json_encode($questionsList); ?>;
    function selectQuestion(index) {
        document.querySelectorAll('.q-item').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.q-item')[index].classList.add('active');
        const qContent = allQuestions[index];
        document.getElementById('displayQuestion').innerHTML = qContent;
        document.getElementById('currentQuestionContent').value = qContent;
        
        document.getElementById('audioPreviewContainer').classList.add('d-none');
        document.getElementById('recordContainer').style.display = 'flex';
        document.getElementById('statusText').textContent = "Nhấn Mic để bắt đầu nói";
        document.getElementById('resultArea').innerHTML = '';
        document.getElementById('resultArea').style.display = 'none';
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/speaking.js?v=<?php echo time(); ?>"></script> 
</body>
</html>