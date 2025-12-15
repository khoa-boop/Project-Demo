<?php
$testData = $_SESSION['full_test_data'] ?? null;
if (!$testData) { echo "<script>window.location='index.php?page=home';</script>"; exit; }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EngVerse Advanced Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* 1. CẤU HÌNH GIAO DIỆN CHUNG */
        nav.navbar, header, footer, .footer { display: none !important; }
        :root { --primary: #6a62d2; --bg-body: #f8f9fa; --bg-card: #ffffff; }
        body { 
            font-family: 'Be Vietnam Pro', sans-serif; 
            background-color: var(--bg-body); 
            margin: 0; 
            padding-top: 70px; 
        }

        /* 2. HEADER CỐ ĐỊNH */
        .compact-header { 
            position: fixed; top: 0; left: 0; width: 100%; height: 65px; 
            background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); 
            border-bottom: 1px solid #e0e0e0; z-index: 999; 
            display: flex; justify-content: space-between; align-items: center; padding: 0 25px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .nav-pills-custom { display: inline-flex; background: #f1f3f5; padding: 5px; border-radius: 50px; }
        .nav-btn { 
            border: none; background: transparent; padding: 8px 20px; border-radius: 50px; 
            font-size: 0.9rem; font-weight: 600; color: #666; transition: 0.2s; 
            display: flex; align-items: center; gap: 6px; cursor: pointer; 
        }
        .nav-btn:hover { background: rgba(0,0,0,0.05); color: var(--primary); }
        .nav-btn.active { background: var(--primary); color: white; box-shadow: 0 2px 8px rgba(106, 98, 210, 0.3); }

        .timer-badge { 
            font-family: monospace; font-size: 1.2rem; font-weight: 700; color: #dc3545; 
            background: #fff5f5; padding: 6px 15px; border-radius: 8px; border: 1px solid #ffc9c9; 
        }

        /* 3. MÀN HÌNH CHỜ (START SCREEN) */
        #start-screen {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: #fff; z-index: 10000;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            text-align: center; padding: 20px; overflow-y: auto;
        }
        .instruction-container {
            display: flex; gap: 30px; flex-wrap: wrap; justify-content: center; max-width: 900px; width: 100%;
        }
        .instruction-box { 
            flex: 1; min-width: 300px; padding: 25px; 
            border-radius: 20px; background: #f8f9fa; border: 1px solid #eee; text-align: left;
        }
        .instruction-item { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; font-size: 1rem; }
        .instruction-icon { width: 35px; height: 35px; background: #eef0ff; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }

        /* BẢNG ĐIỂM QUY ĐỔI */
        .score-table { width: 100%; font-size: 0.9rem; border-collapse: separate; border-spacing: 0; border-radius: 10px; overflow: hidden; border: 1px solid #eee; }
        .score-table th { background: var(--primary); color: white; padding: 10px; font-weight: 600; text-align: center; }
        .score-table td { background: white; padding: 10px; border-bottom: 1px solid #eee; text-align: center; }
        .score-table tr:last-child td { border-bottom: none; }
        .score-row-c1 { color: #6a62d2; font-weight: 700; }
        .score-row-b2 { color: #00b894; font-weight: 700; }

        /* 4. NỘI DUNG BÀI THI */
        .container.test-content { max-width: 900px; margin: 0 auto; display: none; }
        .section-pane { display: none; padding-top: 20px; animation: fadeIn 0.4s ease; }
        .section-pane.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .option-label { display: block; padding: 12px 15px; border: 1px solid #eee; border-radius: 10px; cursor: pointer; margin-bottom: 8px; font-size: 1rem; transition: 0.2s; background: #fff; }
        .option-label:hover { background: #f8f9fa; border-color: #ddd; }
        input[type="radio"]:checked + .option-label { border-color: var(--primary); background: #f0effd; color: var(--primary); font-weight: 700; }
        .passage-box { max-height: 500px; overflow-y: auto; background: #fff; padding: 25px; border: 1px solid #eee; border-radius: 12px; margin-bottom: 25px; line-height: 1.8; font-size: 1.05rem; color: #2d3436; }
    </style>
</head>
<body>

<div id="start-screen">
    <div class="mb-3 text-primary"><i class="bi bi-patch-check-fill" style="font-size: 3.5rem;"></i></div>
    <h2 class="fw-bold mb-4">Bài Kiểm Tra Trình Độ Toàn Diện</h2>
    
    <div class="instruction-container mb-4">
        <div class="instruction-box shadow-sm">
            <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-info-circle me-2"></i>Thông Tin Bài Thi</h5>
            <div class="instruction-item">
                <div class="instruction-icon"><i class="bi bi-clock-history"></i></div>
                <div><strong>Thời gian:</strong> 70 phút (Đếm ngược).</div>
            </div>
            <div class="instruction-item">
                <div class="instruction-icon"><i class="bi bi-layers-fill"></i></div>
                <div><strong>4 Kỹ năng:</strong> Nghe, Nói, Đọc, Viết.</div>
            </div>
            <div class="instruction-item">
                <div class="instruction-icon"><i class="bi bi-headphones"></i></div>
                <div><strong>Lời khuyên:</strong> Dùng tai nghe.</div>
            </div>
            <div class="instruction-item">
                <div class="instruction-icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div><strong>Lưu ý:</strong> Không tải lại trang (F5).</div>
            </div>
        </div>

        <div class="instruction-box shadow-sm">
            <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-trophy me-2"></i>Thang Điểm & Level</h5>
            <table class="score-table">
                <thead>
                    <tr>
                        <th>Điểm Số (Trên 40)</th>
                        <th>Trình Độ (CEFR)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="score-row-c1">35 - 40</td><td><span class="badge bg-primary">C1 (Cao cấp)</span></td></tr>
                    <tr><td class="score-row-b2">27 - 34</td><td><span class="badge bg-success">B2 (Khá giỏi)</span></td></tr>
                    <tr><td style="color: #0984e3; font-weight: 600;">19 - 26</td><td><span class="badge bg-info text-dark">B1 (Trung cấp)</span></td></tr>
                    <tr><td style="color: #fdcb6e; font-weight: 600;">11 - 18</td><td><span class="badge bg-warning text-dark">A2 (Sơ cấp)</span></td></tr>
                    <tr><td style="color: #ff7675; font-weight: 600;">0 - 10</td><td><span class="badge bg-danger">A1 (Căn bản)</span></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex gap-3">
        <a href="index.php?page=home" class="btn btn-outline-secondary btn-lg rounded-pill px-4 py-3 fw-bold">
            <i class="bi bi-arrow-left me-2"></i> QUAY VỀ
        </a>
        <button onclick="startTest()" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow fw-bold fs-5">
            BẮT ĐẦU LÀM BÀI <i class="bi bi-arrow-right ms-2"></i>
        </button>
    </div>
</div>

<div class="compact-header" id="mainHeader" style="display: none !important;">
    <div class="d-flex align-items-center">
        <div class="timer-badge shadow-sm" id="globalTimer">70:00</div>
    </div>
    
    <div class="nav-pills-custom">
        <button type="button" class="nav-btn active" onclick="switchTab('reading')"><i class="bi bi-book"></i> Reading</button>
        <button type="button" class="nav-btn" onclick="switchTab('listening')"><i class="bi bi-headphones"></i> Listening</button>
        <button type="button" class="nav-btn" onclick="switchTab('writing')"><i class="bi bi-pencil"></i> Writing</button>
        <button type="button" class="nav-btn" onclick="switchTab('speaking')"><i class="bi bi-mic"></i> Speaking</button>
    </div>
    
    <button type="button" class="btn btn-link text-secondary text-decoration-none fw-bold small" onclick="confirmExit()">
        THOÁT <i class="bi bi-box-arrow-right"></i>
    </button>
</div>

<div class="container test-content" id="mainContent">
    <form method="POST" id="quizForm" onsubmit="isSubmitted = true;">
        
        <div id="section-reading" class="section-pane active">
            <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info mb-4 rounded-3"><i class="bi bi-info-circle-fill me-2"></i> Reading: 1 Passage (10 Questions)</div>
            <?php if(isset($testData['reading']) && is_array($testData['reading'])): 
                foreach($testData['reading'] as $pIdx => $passage): ?>
                <div class="card mb-5 shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white fw-bold border-bottom py-3 text-primary">PASSAGE CONTENT</div>
                    <div class="card-body bg-light">
                        <div class="passage-box shadow-inset"><?php echo nl2br(htmlspecialchars($passage['passage'] ?? '')); ?></div>
                        <div class="row px-2">
                            <?php if(isset($passage['questions'])): foreach($passage['questions'] as $qIdx => $q): ?>
                                <div class="col-md-12 mb-4 p-3 bg-white rounded-3 border">
                                    <div class="fw-bold text-dark mb-3">Q<?php echo ($pIdx * 10) + ($qIdx + 1); ?>: <?php echo htmlspecialchars($q['q'] ?? ''); ?></div>
                                    <div class="row g-2">
                                        <?php foreach($q['opts'] ?? [] as $opt): ?>
                                            <div class="col-md-6">
                                                <?php $uid = "r_{$pIdx}_{$qIdx}_" . md5($opt); ?>
                                                <input type="radio" class="d-none" name="reading_<?php echo $pIdx; ?>_<?php echo $qIdx; ?>" value="<?php echo htmlspecialchars($opt); ?>" id="<?php echo $uid; ?>">
                                                <label class="option-label" for="<?php echo $uid; ?>"><?php echo htmlspecialchars($opt); ?></label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <div id="section-listening" class="section-pane">
            <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning mb-4 rounded-3"><i class="bi bi-volume-up-fill me-2"></i> Listening: 2 Parts. Bạn được nghe tối đa 3 lần/phần.</div>
            <?php if(isset($testData['listening']) && is_array($testData['listening'])): 
                foreach($testData['listening'] as $pIdx => $part): ?>
                <div class="card mb-4 shadow-sm border-0 rounded-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-bold text-primary">Part <?php echo $pIdx + 1; ?></span>
                        <div>
                            <textarea id="transcript_<?php echo $pIdx; ?>" class="d-none"><?php echo htmlspecialchars($part['transcript'] ?? ''); ?></textarea>
                            
                            <button type="button" class="btn btn-dark rounded-pill px-4 shadow-sm" 
                                    onclick="playPartAudio(this, 'transcript_<?php echo $pIdx; ?>')" 
                                    data-plays="0"
                                    data-audio="<?php echo htmlspecialchars($part['audio'] ?? ''); ?>">
                                <i class="bi bi-play-fill"></i> Play Audio (0/3)
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if(isset($part['questions'])): foreach($part['questions'] as $qIdx => $q): ?>
                            <div class="mb-4 p-3 border-bottom">
                                <div class="fw-bold small mb-3 text-dark">Q<?php echo ($pIdx * 5) + ($qIdx + 1); ?>: <?php echo htmlspecialchars($q['q'] ?? ''); ?></div>
                                <?php foreach($q['opts'] ?? [] as $opt): ?>
                                    <?php $uid = "l_{$pIdx}_{$qIdx}_" . md5($opt); ?>
                                    <input type="radio" class="d-none" name="listening_<?php echo $pIdx; ?>_<?php echo $qIdx; ?>" value="<?php echo htmlspecialchars($opt); ?>" id="<?php echo $uid; ?>">
                                    <label class="option-label d-inline-block me-2 w-100" for="<?php echo $uid; ?>"><?php echo htmlspecialchars($opt); ?></label>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <div id="section-writing" class="section-pane">
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4 rounded-3"><i class="bi bi-pencil-fill me-2"></i> Writing: Viết bài luận (Essay) theo chủ đề.</div>
            <div class="card mb-3 border-success shadow-sm rounded-4" style="border-left: 5px solid #198754;">
                <div class="card-header bg-white fw-bold text-success py-3">ESSAY TOPIC</div>
                <div class="card-body">
                    <div class="p-3 bg-light border rounded mb-3 fw-bold text-secondary">
                        <?php echo nl2br(htmlspecialchars($testData['writing']['topic'] ?? '')); ?>
                    </div>
                    <textarea class="form-control p-3 shadow-sm border-0 bg-light" id="writingEssay" name="writing_essay" rows="15" placeholder="Viết bài làm của bạn tại đây..." oninput="countWords()"></textarea>
                    <div class="d-flex justify-content-end mt-2">
                        <span class="badge bg-light text-dark border p-2"><i class="bi bi-fonts"></i> Số từ: <span id="wordCount" class="fw-bold text-primary">0</span></span>
                    </div>
                </div>
            </div>
        </div>

        <div id="section-speaking" class="section-pane">
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 rounded-3"><i class="bi bi-mic-fill me-2"></i> Speaking: Nhấn Micro để ghi âm câu trả lời.</div>
            <div class="card mb-4 border-danger shadow-sm rounded-4" style="border-left: 5px solid #dc3545;">
                <div class="card-header bg-white fw-bold text-danger py-3">SPEAKING TOPIC</div>
                <div class="card-body">
                    <div class="p-4 bg-light border rounded mb-4 fw-bold">
                        <?php echo nl2br(htmlspecialchars($testData['speaking']['topic'] ?? '')); ?>
                    </div>
                    <div class="text-center py-4">
                        <div class="mb-2">
                            <button type="button" class="btn btn-outline-danger rounded-circle p-4 shadow-lg scale-hover" onclick="toggleDictation()" style="width:90px;height:90px;">
                                <i class="bi bi-mic-fill fs-2"></i>
                            </button>
                        </div>
                        <div id="micStatus" class="small mt-2 text-muted fw-bold">Nhấn Micro để nói</div>
                    </div>
                    <label class="small text-muted mb-1">Văn bản tự động nhận diện (Không thể chỉnh sửa):</label>
                    <textarea class="form-control bg-white shadow-sm" id="speakingInput" name="speaking_text" rows="6" readonly placeholder="Nội dung bạn nói sẽ hiện tại đây..."></textarea>
                </div>
            </div>
            
            <div class="text-center mt-5 mb-5">
                <button type="submit" name="submit_quiz" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg fw-bold fs-5" onclick="return confirm('Bạn chắc chắn muốn nộp bài?')">
                    <i class="bi bi-send-fill me-2"></i> NỘP BÀI THI
                </button>
            </div>
        </div>

    </form>
</div>

<script>
    const sections = ['reading', 'listening', 'writing', 'speaking'];
    let currentStep = 0;
    let isTestStarted = false;
    let isSubmitted = false;
    
    // --- 1. START & EXIT ---
    function startTest() {
        document.getElementById('start-screen').style.display = 'none';
        document.getElementById('mainHeader').style.display = 'flex';
        document.getElementById('mainContent').style.display = 'block';
        isTestStarted = true;
        initTimer();
    }

    function confirmExit() {
        if(confirm('Cảnh báo: Nếu thoát bây giờ, bài làm của bạn sẽ KHÔNG được lưu và bị tính 0 điểm. Bạn có chắc chắn không?')) {
            isSubmitted = true;
            window.location.href = 'index.php?page=home';
        }
    }

    window.addEventListener('beforeunload', function (e) {
        if (isTestStarted && !isSubmitted) { e.preventDefault(); e.returnValue = ''; }
    });

    // --- 2. TIMER (MODIFIED: 70 MINUTES) ---
    // Đổi 60 * 60 thành 70 * 60
    let remainingTime = 70 * 60; 
    
    function initTimer() {
        const interval = setInterval(() => {
            remainingTime--;
            let m = Math.floor(remainingTime / 60).toString().padStart(2, '0');
            let s = (remainingTime % 60).toString().padStart(2, '0');
            document.getElementById('globalTimer').innerText = `${m}:${s}`;

            if (remainingTime <= 0) {
                clearInterval(interval);
                alert("Hết giờ! Hệ thống đang tự động nộp bài.");
                isSubmitted = true;
                document.getElementById('quizForm').submit();
            }
        }, 1000);
    }

    // --- 3. NAVIGATION ---
    function switchTab(id) { 
        stopAllAudio(); 
        currentStep = sections.indexOf(id); 
        updateUI(); 
    }

    function updateUI() {
        document.querySelectorAll('.section-pane').forEach(el => el.classList.remove('active'));
        document.getElementById('section-' + sections[currentStep]).classList.add('active');
        document.querySelectorAll('.nav-btn').forEach((btn, idx) => idx === currentStep ? btn.classList.add('active') : btn.classList.remove('active'));
        window.scrollTo({ top: 0, behavior: 'instant' }); 
    }

    // --- 4. AUDIO LOGIC ---
    let currentAudioObj = null; 
    let currentBtn = null;

    function stopAllAudio() {
        if (currentAudioObj instanceof Audio) {
            currentAudioObj.pause();
            currentAudioObj.currentTime = 0;
        }
        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
        resetButtonUI();
    }

    function resetButtonUI() {
        if (currentBtn) {
            let plays = parseInt(currentBtn.getAttribute('data-plays'));
            if (plays >= 3) {
                currentBtn.innerHTML = `Đã hết lượt`;
                currentBtn.className = 'btn btn-secondary rounded-pill px-4 disabled';
                currentBtn.disabled = true;
            } else {
                currentBtn.innerHTML = `<i class="bi bi-play-fill"></i> Nghe lại (${plays}/3)`;
                currentBtn.className = 'btn btn-dark rounded-pill px-4 shadow-sm';
            }
            currentBtn = null;
            currentAudioObj = null;
        }
    }

    function playPartAudio(btn, transcriptId) {
        let plays = parseInt(btn.getAttribute('data-plays'));
        
        // Tạm dừng/Tiếp tục nếu đang nghe dở
        if (currentBtn === btn && currentAudioObj) {
            if (currentAudioObj instanceof Audio) {
                if (!currentAudioObj.paused) {
                    currentAudioObj.pause();
                    btn.innerHTML = `<i class="bi bi-play-circle"></i> Tiếp tục (${plays}/3)`;
                    btn.className = 'btn btn-warning rounded-pill px-4 shadow-sm';
                    return;
                } else {
                    currentAudioObj.play();
                    btn.innerHTML = `<i class="bi bi-pause-circle"></i> Tạm dừng (${plays}/3)`;
                    btn.className = 'btn btn-danger rounded-pill px-4 shadow-sm';
                    return;
                }
            } else {
                // TTS
                if (window.speechSynthesis.speaking && !window.speechSynthesis.paused) {
                    window.speechSynthesis.pause();
                    btn.innerHTML = `<i class="bi bi-play-circle"></i> Tiếp tục (${plays}/3)`;
                    btn.className = 'btn btn-warning rounded-pill px-4 shadow-sm';
                    return;
                }
                if (window.speechSynthesis.paused) {
                    window.speechSynthesis.resume();
                    btn.innerHTML = `<i class="bi bi-pause-circle"></i> Tạm dừng (${plays}/3)`;
                    btn.className = 'btn btn-danger rounded-pill px-4 shadow-sm';
                    return;
                }
            }
        }

        // Bắt đầu mới
        if (currentBtn && currentBtn !== btn) stopAllAudio(); 
        if (plays >= 3) return alert("Bạn đã hết lượt nghe cho phần này!");

        let newPlays = plays + 1;
        btn.setAttribute('data-plays', newPlays);
        currentBtn = btn;
        btn.innerHTML = `<i class="bi bi-pause-circle"></i> Đang phát (${newPlays}/3)...`;
        btn.className = 'btn btn-danger rounded-pill px-4 shadow-sm';

        const audioSrc = btn.getAttribute('data-audio');

        // ƯU TIÊN 1: PHÁT FILE MP3
        if (audioSrc && audioSrc.trim() !== "") {
            currentAudioObj = new Audio(audioSrc);
            currentAudioObj.play().catch(e => {
                console.error(e);
                alert("Lỗi phát file âm thanh. Chuyển sang chế độ đọc văn bản.");
                // Fallback xuống TTS nếu lỗi file
                playTTS(btn, transcriptId);
            });
            currentAudioObj.onended = function() { resetButtonUI(); };
        } else {
            // ƯU TIÊN 2: NẾU KHÔNG CÓ FILE -> DÙNG GIỌNG MÁY (TTS)
            playTTS(btn, transcriptId);
        }
    }

    function playTTS(btn, transcriptId) {
        const text = document.getElementById(transcriptId).value;
        if ('speechSynthesis' in window) {
            const u = new SpeechSynthesisUtterance(text); u.lang = 'en-US'; u.rate = 0.9;
            currentAudioObj = u;
            u.onend = function() { resetButtonUI(); };
            u.onerror = function() { resetButtonUI(); };
            window.speechSynthesis.cancel(); 
            window.speechSynthesis.speak(u);
        } else {
            alert("Trình duyệt không hỗ trợ âm thanh.");
            resetButtonUI();
        }
    }

    // --- 5. WRITING WORD COUNT ---
    function countWords() {
        const text = document.getElementById('writingEssay').value.trim();
        const count = text ? text.split(/\s+/).length : 0;
        const badge = document.getElementById('wordCount');
        badge.innerText = count;
        if(count < 150) badge.classList.replace('text-success', 'text-danger');
        else badge.classList.replace('text-danger', 'text-success');
    }

    // --- 6. SPEAKING (CONTINUOUS) ---
    let recognition;
    let isRecording = false;
    let finalTranscript = '';

    function initRecognition() {
        if (!window.webkitSpeechRecognition) return null;
        const rec = new webkitSpeechRecognition();
        rec.lang = "en-US"; rec.continuous = true; rec.interimResults = true; 
        rec.onstart = () => {
            isRecording = true;
            document.getElementById('micStatus').innerText = "Đang ghi âm... (Nói liên tục)";
            document.getElementById('micStatus').className = "small mt-2 text-danger fw-bold blink";
        };
        rec.onresult = (event) => {
            let interimTranscript = '';
            for (let i = event.resultIndex; i < event.results.length; ++i) {
                if (event.results[i].isFinal) finalTranscript += event.results[i][0].transcript + '. ';
                else interimTranscript += event.results[i][0].transcript;
            }
            document.getElementById('speakingInput').value = finalTranscript + interimTranscript;
        };
        rec.onend = () => {
            if (isRecording) rec.start(); 
            else {
                document.getElementById('micStatus').innerText = "Nhấn Mic để nói";
                document.getElementById('micStatus').className = "small mt-2 text-muted fw-bold";
            }
        };
        return rec;
    }

    function toggleDictation() {
        if (!window.webkitSpeechRecognition) return alert("Vui lòng dùng Chrome/Edge.");
        if ('speechSynthesis' in window) window.speechSynthesis.cancel(); 
        if (!recognition) recognition = initRecognition();
        if (isRecording) stopDictation();
        else {
            finalTranscript = document.getElementById('speakingInput').value; 
            if(finalTranscript && !finalTranscript.endsWith(' ')) finalTranscript += ' ';
            recognition.start();
        }
    }

    function stopDictation() {
        isRecording = false; 
        if(recognition) recognition.stop();
    }
</script>

<style>
    @keyframes blinker { 50% { opacity: 0.5; } }
    .blink { animation: blinker 1s linear infinite; }
</style>
</body>
</html>