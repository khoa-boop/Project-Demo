<?php
// Giả lập dữ liệu (PHP giữ nguyên)
if (!isset($bossData)) {
    $bossData = [
        'name' => 'Shadow Dragon',
        'hp' => 100,
        'bg_color' => '#8e44ad',
        'image' => 'https://cdn-icons-png.flaticon.com/512/3062/3062634.png',
        'level_target' => 'B1'
    ];
}
// $questions = [...]; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Boss Fight - EngVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Outfit:wght@400;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* --- GIỮ NGUYÊN TOÀN BỘ CSS CŨ --- */
        :root {
            --bg-battle: #2c3e50;
            --boss-color: <?php echo $bossData['bg_color']; ?>;
            --player-hp: #e74c3c;
            --boss-hp: #f1c40f;
        }
        
        body { 
            background: var(--bg-battle); 
            font-family: 'Outfit', sans-serif; 
            color: white; 
            height: 100vh; overflow: hidden;
            display: flex; flex-direction: column;
        }

        .arena {
            flex: 1; position: relative;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            background: radial-gradient(circle at center, #34495e 0%, #1a1a2e 100%);
        }

        .boss-container {
            text-align: center; position: relative; z-index: 2;
            transition: transform 0.2s;
        }
        .boss-avatar {
            width: 180px; height: 180px;
            filter: drop-shadow(0 0 20px rgba(46, 204, 113, 0.6));
            animation: float 3s ease-in-out infinite;
        }
        .boss-name { font-family: 'Fredoka', sans-serif; font-size: 1.5rem; margin-top: 10px; letter-spacing: 1px; }
        
        .hp-bar-container {
            width: 300px; height: 20px; background: rgba(0,0,0,0.5);
            border-radius: 10px; margin: 10px auto; overflow: hidden;
            border: 2px solid #fff;
        }
        .hp-fill {
            height: 100%; background: var(--boss-hp); width: 100%;
            transition: width 0.5s ease-out;
            box-shadow: inset 0 -2px 0 rgba(0,0,0,0.2);
        }

        .player-stats {
            position: absolute; bottom: 20px; left: 20px;
            background: rgba(0,0,0,0.6); padding: 15px; border-radius: 15px;
            border: 2px solid rgba(255,255,255,0.2);
            display: flex; align-items: center; gap: 15px;
        }
        .hearts { font-size: 1.5rem; color: var(--player-hp); letter-spacing: 5px; }

        .question-panel {
            background: white; color: #333;
            border-top-left-radius: 30px; border-top-right-radius: 30px;
            padding: 30px; min-height: 250px;
            box-shadow: 0 -10px 50px rgba(0,0,0,0.5);
            position: relative; z-index: 10;
            animation: slideUp 0.5s ease-out;
        }
        
        .question-text { font-size: 1.4rem; font-weight: 700; margin-bottom: 25px; text-align: center; }
        
        .options-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 15px;
            max-width: 800px; margin: 0 auto;
        }
        
        .btn-option {
            background: #f1f2f6; border: 2px solid #dfe4ea;
            padding: 15px; border-radius: 12px;
            font-size: 1.1rem; font-weight: 600; color: #2f3542;
            transition: 0.2s; text-align: left; position: relative;
            overflow: hidden;
        }
        .btn-option:hover { transform: translateY(-3px); border-color: var(--boss-color); background: white; }
        .btn-option:active { transform: scale(0.98); }
        .btn-option:disabled { opacity: 0.6; pointer-events: none; transform: none; }

        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes slideUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
        
        .shake { animation: shake 0.5s; }
        @keyframes shake { 0% { transform: translate(1px, 1px) rotate(0deg); } 10% { transform: translate(-1px, -2px) rotate(-1deg); } 20% { transform: translate(-3px, 0px) rotate(1deg); } 30% { transform: translate(3px, 2px) rotate(0deg); } 40% { transform: translate(1px, -1px) rotate(1deg); } 50% { transform: translate(-1px, 2px) rotate(-1deg); } 60% { transform: translate(-3px, 1px) rotate(0deg); } 70% { transform: translate(3px, 1px) rotate(-1deg); } 80% { transform: translate(-1px, -1px) rotate(1deg); } 90% { transform: translate(1px, 2px) rotate(0deg); } 100% { transform: translate(1px, -2px) rotate(-1deg); } }

        .damage-text {
            position: absolute; font-size: 2rem; font-weight: 900; color: #fff;
            text-shadow: 2px 2px 0 #000; pointer-events: none;
            animation: damageFloat 1s forwards;
        }
        @keyframes damageFloat { 0% { opacity: 1; transform: translateY(0) scale(1); } 100% { opacity: 0; transform: translateY(-50px) scale(1.5); } }

        .correct-bg { background-color: #2ecc71 !important; color: white !important; border-color: #27ae60 !important; }
        .wrong-bg { background-color: #e74c3c !important; color: white !important; border-color: #c0392b !important; }

        .game-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.9); z-index: 999;
            display: none; flex-direction: column; justify-content: center; align-items: center;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="arena">
    <div class="boss-container" id="boss">
        <div class="hp-bar-container">
            <div class="hp-fill" id="bossHpBar"></div>
        </div>
        <div class="text-warning small fw-bold mb-2">BOSS HP: <span id="bossHpText"><?php echo $bossData['hp']; ?></span></div>
        <img src="<?php echo $bossData['image']; ?>" class="boss-avatar">
        <div class="boss-name text-uppercase"><?php echo $bossData['name']; ?></div>
    </div>

    <div class="player-stats">
        <div class="d-flex align-items-center gap-2">
            <img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" width="40">
            <div>
                <div class="fw-bold small">YOU</div>
                <div class="hearts" id="playerLives">
                    <i class="bi bi-heart-fill"></i>
                    <i class="bi bi-heart-fill"></i>
                    <i class="bi bi-heart-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="question-panel">
    <div class="container">
        <div class="d-flex justify-content-between mb-3 text-muted small fw-bold">
            <span>BATTLE PROGRESS</span>
            <span id="qCount">1/10</span>
        </div>
        
        <h3 class="question-text" id="qText">Loading question...</h3>
        
        <div class="options-grid" id="optionsArea">
            </div>
    </div>
</div>

<div class="game-overlay" id="winOverlay">
    <h1 class="display-1 fw-bold text-warning mb-3">VICTORY!</h1>
    <p class="fs-4 text-white mb-4">Bạn đã đánh bại Boss và thăng hạng!</p>
    <div class="boss-avatar mb-4" style="animation: none; filter: grayscale(1);">
        <img src="<?php echo $bossData['image']; ?>" width="100">
    </div>
    <a href="index.php?page=placement" class="btn btn-lg btn-success rounded-pill px-5 fw-bold shadow">
        TIẾP TỤC HÀNH TRÌNH <i class="bi bi-arrow-right"></i>
    </a>
</div>

<div class="game-overlay" id="loseOverlay">
    <h1 class="display-1 fw-bold text-danger mb-3">DEFEATED</h1>
    <p class="fs-4 text-white mb-4">Bạn đã hết mạng. Hãy luyện tập thêm nhé!</p>
    <a href="index.php?page=placement" class="btn btn-lg btn-outline-light rounded-pill px-5 fw-bold">
        THỬ LẠI
    </a>
</div>

<script>
    // 1. CONFIG
    const maxBossHp = <?php echo $bossData['hp']; ?>;
    let currentBossHp = maxBossHp;
    let playerLives = 3;
    const damagePerHit = 10;
    const questions = <?php echo json_encode($questions); ?>;
    let currentQIndex = 0;

    // Elements
    const bossEl = document.getElementById('boss');
    const hpBar = document.getElementById('bossHpBar');
    const hpText = document.getElementById('bossHpText');
    const livesEl = document.getElementById('playerLives');
    const qText = document.getElementById('qText');
    const optionsArea = document.getElementById('optionsArea');
    const qCount = document.getElementById('qCount');

    // Sounds
    const audioHit = new Audio('https://assets.mixkit.co/active_storage/sfx/2571/2571-preview.mp3');
    const audioWrong = new Audio('https://assets.mixkit.co/active_storage/sfx/2572/2572-preview.mp3');
    const audioWin = new Audio('https://assets.mixkit.co/active_storage/sfx/1435/1435-preview.mp3');

    // 2. INIT GAME
    function loadQuestion() {
        if (currentQIndex >= questions.length) return;

        const q = questions[currentQIndex];
        qText.innerHTML = q.q;
        qCount.innerText = `${currentQIndex + 1}/${questions.length}`;
        
        optionsArea.innerHTML = '';
        q.opts.forEach((opt, idx) => {
            const btn = document.createElement('button');
            btn.className = 'btn btn-option';
            btn.innerHTML = `<span class="fw-bold me-2 text-primary">${String.fromCharCode(65+idx)}.</span> ${opt}`;
            btn.onclick = () => checkAnswer(idx, q.correct, btn);
            optionsArea.appendChild(btn);
        });
    }

    // 3. GAMEPLAY
    function checkAnswer(selected, correct, btn) {
        // Nếu nút đã bị disable (do đã chọn sai trước đó) thì không làm gì
        if(btn.disabled) return;

        if (selected === correct) {
            // --- TRƯỜNG HỢP ĐÚNG ---
            
            // 1. Khóa TẤT CẢ các nút lại để không bấm tiếp được
            const allBtns = document.querySelectorAll('.btn-option');
            allBtns.forEach(b => b.disabled = true);

            // 2. Hiện màu xanh
            btn.classList.add('correct-bg');
            
            // 3. Tấn công Boss
            attackBoss();

            // 4. CHỈ KHI ĐÚNG MỚI CHUYỂN CÂU (sau 1.5s)
            setTimeout(() => {
                if (currentBossHp > 0) { // Nếu boss chưa chết thì mới qua câu
                    currentQIndex++;
                    if (currentQIndex < questions.length) {
                        loadQuestion();
                    } else {
                        // Hết câu hỏi mà boss chưa chết
                        if (currentBossHp > 0) endGame(false);
                    }
                }
            }, 1500);

        } else {
            // --- TRƯỜNG HỢP SAI ---
            
            // 1. Hiện màu đỏ
            btn.classList.add('wrong-bg');
            
            // 2. Khóa CHÍNH NÚT NÀY lại (để không bấm lại đáp án sai này nữa)
            // CÁC NÚT KHÁC VẪN MỞ ĐỂ CHỌN LẠI
            btn.disabled = true;

            // 3. Trừ mạng người chơi
            takeDamage();

            // 4. QUAN TRỌNG: KHÔNG GỌI loadQuestion() hay currentQIndex++
            // Người chơi ở lại màn hình này và phải chọn đáp án khác.
        }
    }

    function attackBoss() {
        audioHit.currentTime = 0; audioHit.play();
        currentBossHp = Math.max(0, currentBossHp - damagePerHit);
        updateBossUI();

        bossEl.classList.add('shake');
        setTimeout(() => bossEl.classList.remove('shake'), 500);

        showFloatingText(`-${damagePerHit}`, '#f1c40f');

        if (currentBossHp <= 0) {
            setTimeout(() => endGame(true), 1000);
        }
    }

    function takeDamage() {
        audioWrong.currentTime = 0; audioWrong.play();
        playerLives--;
        updatePlayerUI();
        
        document.body.style.backgroundColor = '#c0392b';
        setTimeout(() => document.body.style.backgroundColor = 'var(--bg-battle)', 200);

        showFloatingText('-1 ❤', '#e74c3c');

        if (playerLives <= 0) {
            // Vô hiệu hóa tất cả nút để không bấm được nữa khi đã chết
            const allBtns = document.querySelectorAll('.btn-option');
            allBtns.forEach(b => b.disabled = true);
            
            setTimeout(() => endGame(false), 1000);
        }
    }

    // 4. UI UPDATES
    function updateBossUI() {
        const pct = (currentBossHp / maxBossHp) * 100;
        hpBar.style.width = `${pct}%`;
        hpText.innerText = currentBossHp;
        
        if (pct < 30) hpBar.style.background = '#e74c3c';
        else if (pct < 60) hpBar.style.background = '#f39c12';
    }

    function updatePlayerUI() {
        let heartsHtml = '';
        for(let i=0; i<playerLives; i++) heartsHtml += '<i class="bi bi-heart-fill"></i> ';
        for(let i=playerLives; i<3; i++) heartsHtml += '<i class="bi bi-heart text-secondary opacity-50"></i> '; 
        livesEl.innerHTML = heartsHtml;
    }

    function showFloatingText(text, color) {
        const floatEl = document.createElement('div');
        floatEl.className = 'damage-text';
        floatEl.innerText = text;
        floatEl.style.color = color;
        floatEl.style.left = '50%';
        floatEl.style.top = '40%';
        bossEl.appendChild(floatEl);
        setTimeout(() => floatEl.remove(), 1000);
    }

    // 5. END GAME
    function endGame(isWin) {
        if (isWin) {
            audioWin.play();
            saveVictory();
            document.getElementById('winOverlay').style.display = 'flex';
        } else {
            document.getElementById('loseOverlay').style.display = 'flex';
        }
    }

    function saveVictory() {
        const formData = new FormData();
        formData.append('level', '<?php echo $bossData['level_target']; ?>');

        fetch('index.php?page=placement&action=win_boss', {
            method: 'POST',
            body: formData
        }).then(res => res.json())
        .then(data => {
            console.log('Saved:', data);
        });
    }

    loadQuestion();
</script>

</body>
</html>