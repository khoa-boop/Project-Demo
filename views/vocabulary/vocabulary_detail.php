<?php require_once 'helpers/Auth.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<script>
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
</script>

<style>
    /* --- KHAI BÁO BIẾN MÀU --- */
    :root {
        --primary-color: #6a62d2;
        --bg-body: #f8f9fa;
        --bg-card: #ffffff;
        --text-main: #2d3436;
        --text-muted: #636e72;
        --border-color: #eee;
        --card-back-bg: #fcfcfd;
        --btn-bg: #ffffff;
        --input-bg: #f1f3f5; /* Màu nền input sáng */
    }

    [data-theme="dark"] {
        --bg-body: #0f172a;
        --bg-card: #1e293b;
        --text-main: #e2e8f0;
        --text-muted: #94a3b8; /* Màu xám sáng cho placeholder */
        --border-color: #334155;
        --card-back-bg: #1e293b;
        --btn-bg: #1e293b;
        --input-bg: #0f172a; /* Màu nền input tối */
    }

    /* CSS LAYOUT */
    body { background-color: var(--bg-body); margin: 0; padding: 0; overflow: hidden; font-family: 'Plus Jakarta Sans', sans-serif; transition: background 0.3s; color: var(--text-main); }
    .main-wrapper { height: 100vh; display: flex; flex-direction: column; }
    
    .app-header { 
        height: 70px; padding: 0 30px; z-index: 10; position: relative; 
        background: var(--bg-card); 
        border-bottom: 1px solid var(--border-color);
        transition: 0.3s;
    }
    
    /* Buttons */
    .btn-circle-small { 
        width: 40px; height: 40px; border-radius: 50%; 
        border: 1px solid var(--border-color); 
        background: var(--btn-bg); 
        color: var(--text-main); 
        display: flex; align-items: center; justify-content: center; 
        text-decoration: none; transition: 0.2s; padding: 0; 
    }
    .btn-circle-small:hover { border-color: var(--primary-color); color: var(--primary-color); }

    .topic-title { font-size: 1.2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px; color: var(--primary-color); }
    .counter-text { color: var(--text-muted); }
    
    /* --- [FIX] THANH TÌM KIẾM --- */
    .search-box-wrapper { width: 250px; }
    
    .search-input { 
        background-color: var(--input-bg) !important; 
        color: var(--text-main) !important; 
        border: 1px solid var(--border-color) !important;
        transition: 0.3s;
    }
    
    .search-input:focus { 
        background-color: var(--input-bg) !important; 
        color: var(--text-main) !important; 
        border-color: var(--primary-color) !important; 
        box-shadow: 0 0 0 4px rgba(106, 98, 210, 0.1); 
    }

    /* Quan trọng: Màu chữ placeholder (Tìm từ...) */
    .search-input::placeholder {
        color: var(--text-muted) !important;
        opacity: 0.7;
    }

    .learning-area { flex: 1; display: flex; align-items: center; justify-content: center; position: relative; padding: 20px; overflow: hidden; }
    
    /* CARD 3D */
    .scene { width: 100%; max-width: 700px; height: 360px; perspective: 1200px; position: relative; z-index: 1; }
    .card-3d { width: 100%; height: 100%; position: relative; transform-style: preserve-3d; cursor: pointer; transition: transform 0.6s cubic-bezier(0.4, 0.2, 0.2, 1), opacity 0.3s ease; }
    .card-3d.switching { opacity: 0; transform: scale(0.97); }
    .card-3d.is-flipped { transform: rotateY(180deg); }
    
    .card-face { 
        position: absolute; width: 100%; height: 100%; backface-visibility: hidden; 
        border-radius: 24px; 
        background: var(--bg-card); /* Theme aware */
        overflow: hidden; 
        border: 1px solid var(--border-color); 
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
    }
    .card-back { transform: rotateY(180deg); }

    /* FRONT DESIGN */
    .front-layout { display: flex; height: 100%; width: 100%; align-items: center; }
    .img-column { 
        width: 45%; height: 100%; 
        background: var(--bg-body); /* Theme aware */
        display: flex; align-items: center; justify-content: center; overflow: hidden; 
        border-right: 1px solid var(--border-color); 
    }
    .img-column img { width: 100%; height: 100%; object-fit: contain; padding: 20px; }
    .text-column { width: 55%; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: flex-start; padding: 0 40px; text-align: left; }
    
    /* BACK DESIGN */
    .back-layout { display: flex; height: 100%; }
    .back-section { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 30px; text-align: center; }
    .border-right-md { border-right: 1px solid var(--border-color); }
    .bg-subtle { background-color: var(--card-back-bg); }

    /* TEXT STYLES */
    .word-text { font-size: 3.5rem; font-weight: 800; color: var(--primary-color); margin: 0; line-height: 1.1; word-wrap: break-word; }
    .word-details { display: flex; gap: 15px; margin-top: 15px; align-items: center; }
    .badge-type { background: var(--bg-body); color: var(--text-muted); padding: 4px 12px; border-radius: 6px; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; border: 1px solid var(--border-color); }
    .text-ipa { font-family: sans-serif; color: var(--text-muted); font-style: italic; font-size: 1.2rem; }
    .hint-text { margin-top: 30px; font-size: 0.85rem; color: var(--text-muted); opacity: 0.7; }
    
    .label-muted { font-size: 0.8rem; font-weight: 700; color: var(--text-muted); letter-spacing: 1.5px; display: block; margin-bottom: 15px; opacity: 0.6; }
    .text-meaning { font-size: 2rem; font-weight: 700; color: var(--text-main); margin: 0; line-height: 1.3; }
    .text-example { font-size: 1.3rem; color: var(--text-main); font-style: italic; margin: 0; max-width: 90%; line-height: 1.5; }

    /* BUTTONS */
    .pos-top-right { position: absolute; top: 20px; right: 20px; z-index: 10; }
    .pos-bottom-right { position: absolute; bottom: 20px; right: 20px; z-index: 10; }
    
    .btn-icon-circle { 
        width: 45px; height: 45px; border-radius: 50%; 
        background: var(--btn-bg); 
        border: 1px solid var(--border-color); 
        color: var(--primary-color); 
        font-size: 1.5rem; display: flex; align-items: center; justify-content: center; transition: 0.2s; padding: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
    }
    .btn-icon-circle:hover { transform: scale(1.1); border-color: var(--primary-color); }
    
    .nav-btn { 
        width: 55px; height: 55px; border-radius: 50%; 
        background: var(--btn-bg); 
        border: 1px solid var(--border-color); 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        font-size: 1.4rem; color: var(--text-main); 
        margin: 0 25px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; transition: 0.2s; 
    }
    .nav-btn:hover { background: var(--primary-color); color: white; border-color: var(--primary-color); transform: scale(1.05); }
    
    .mobile-footer { height: 70px; z-index: 10; background: var(--bg-card); border-top: 1px solid var(--border-color); }
    .nav-mobile { width: 50px; height: 50px; margin: 0; }

    /* STATUS MARK */
    .status-dot { width: 45px; height: 45px; border-radius: 50%; border: 2px dashed var(--border-color); display: flex; align-items: center; justify-content: center; color: transparent; font-size: 1.4rem; transition: 0.3s; background: var(--bg-card); }
    .status-dot.learned { border-style: solid; border-color: #20c997; background: #20c997; color: white; box-shadow: 0 3px 10px rgba(32, 201, 151, 0.3); }

    @media (max-width: 1199px) {
        .app-header { padding: 10px 20px; flex-wrap: wrap; height: auto; min-height: 70px; }
        .search-box-wrapper { width: 100%; margin-top: 10px; order: 3; }
        .topic-title { max-width: none; }
        .scene { height: 550px; max-width: 360px; }
        .front-layout { flex-direction: column; padding: 0; }
        .img-column { width: 100%; height: 45%; border-right: none; border-bottom: 1px solid var(--border-color); padding: 20px; }
        .text-column { width: 100%; height: 55%; padding: 20px; text-align: center; align-items: center; } 
        .word-text { font-size: 3rem; }
        .back-layout { flex-direction: column; }
        .border-right-md { border-right: none; border-bottom: 1px solid var(--border-color); height: 45%; }
        .bg-subtle { height: 55%; }
        .text-meaning { font-size: 1.8rem; }
        .text-example { font-size: 1.2rem; max-width: 100%; }
    }
</style>

<div class="main-wrapper">
    
    <div class="app-header d-flex justify-content-between align-items-center shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <a href="index.php?page=vocabulary" class="btn-circle-small shadow-sm btn-back">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div style="line-height: 1.2;">
                <h5 class="fw-bold m-0 topic-title">
                    <?php echo htmlspecialchars($selectedCategory ?? 'Topic'); ?>
                </h5>
                <small class="fw-bold counter-text">
                    <span id="currentIndex">1</span> / <span id="totalIndex">0</span> từ
                </small>
            </div>
        </div>

        <div class="search-box-wrapper">
            <input type="text" id="searchInput" class="form-control rounded-pill search-input" 
                   placeholder="Tìm từ..." oninput="filterVocab()">
        </div>
    </div>

    <div class="learning-area">
        <?php if (empty($vocabList)): ?>
            <div class="text-center mt-5" style="color: var(--text-muted)">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Chưa có dữ liệu từ vựng.</p>
            </div>
        <?php else: ?>

            <button class="nav-btn prev d-none d-xl-flex" onclick="prevCard()">
                <i class="bi bi-chevron-left"></i>
            </button>

            <div class="scene">
                <div class="card-3d" onclick="flipCard()">
                    
                    <div class="card-face card-front shadow-lg">
                        <div class="pos-top-right">
                            <button class="btn-icon-circle btn-audio" onclick="playAudio(event)">
                                <i class="bi bi-volume-up-fill"></i>
                            </button>
                        </div>

                        <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="pos-bottom-right">
                            <div class="status-dot" id="statusMark" title="Đã xem nghĩa">
                                <i class="bi bi-check-lg"></i>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="front-layout">
                            <div class="img-column">
                                <img id="frontImage" src="" alt="Word Img" onerror="this.src='assets/images/default.png'">
                            </div>
                            <div class="text-column">
                                <h1 id="frontWord" class="word-text">...</h1>
                                <div class="word-details">
                                    <span id="frontType" class="badge-type"></span>
                                    <span id="frontIpa" class="text-ipa"></span>
                                </div>
                                <div class="hint-text"><i class="bi bi-arrow-repeat"></i> Chạm để xem nghĩa</div>
                            </div>
                        </div>
                    </div>

                    <div class="card-face card-back shadow-lg">
                        <div class="back-layout">
                            <div class="back-section border-right-md">
                                <span class="label-muted">ĐỊNH NGHĨA</span>
                                <h3 id="backMeaning" class="text-meaning">...</h3>
                            </div>
                            <div class="back-section bg-subtle">
                                <span class="label-muted">VÍ DỤ</span>
                                <p id="backExample" class="text-example">...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="nav-btn next d-none d-xl-flex" onclick="nextCard()">
                <i class="bi bi-chevron-right"></i>
            </button>

        <?php endif; ?>
    </div>

    <div class="mobile-footer d-xl-none d-flex justify-content-center align-items-center gap-4">
        <button class="nav-btn nav-mobile" onclick="prevCard()">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="nav-btn nav-mobile" onclick="nextCard()">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>
</div>

<script>
    const allVocabs = <?php echo json_encode($vocabList ?? [], JSON_UNESCAPED_UNICODE); ?>;
    let filteredVocabs = [...allVocabs];
    let currentIndex = 0;
    let learnedSession = new Set(); 

    const cardEl = document.querySelector('.card-3d');
    const statusMark = document.getElementById('statusMark');

    document.addEventListener('DOMContentLoaded', () => {
        if (allVocabs.length === 0) return;
        renderCard(0, false);
    });

    function renderCard(index, animate = true) {
        if(filteredVocabs.length === 0) return;
        
        if(animate) cardEl.classList.add('switching');

        setTimeout(() => {
            const vocab = filteredVocabs[index];
            cardEl.classList.remove('is-flipped'); 

            document.getElementById('frontWord').textContent = vocab.word || 'No Word';
            document.getElementById('frontImage').src = vocab.image_url ? vocab.image_url : 'assets/images/default.png';
            document.getElementById('frontType').textContent = vocab.word_type || '';
            document.getElementById('frontIpa').textContent = vocab.ipa ? `/${vocab.ipa}/` : '';
            document.getElementById('backMeaning').textContent = vocab.meaning || '';
            document.getElementById('backExample').textContent = vocab.example ? `"${vocab.example}"` : '';
            
            document.getElementById('currentIndex').textContent = index + 1;
            document.getElementById('totalIndex').textContent = filteredVocabs.length;

            if(statusMark) {
                if (learnedSession.has(vocab.id)) statusMark.classList.add('learned');
                else statusMark.classList.remove('learned');
            }

            if(animate) cardEl.classList.remove('switching');

        }, animate ? 250 : 0);
    }

    function flipCard() { 
        cardEl.classList.toggle('is-flipped'); 
        const vocab = filteredVocabs[currentIndex];
        
        if (!learnedSession.has(vocab.id)) {
            learnedSession.add(vocab.id);
            if(statusMark) statusMark.classList.add('learned');

            fetch('index.php?page=vocabulary&action=mark_word', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ vocab_id: vocab.id, status: true })
            }).catch(err => console.error(err));
        }
    }

    function playAudio(e) {
        e.stopPropagation(); 
        const vocab = filteredVocabs[currentIndex];
        if (vocab.audio_url) new Audio(vocab.audio_url).play();
        else {
            const ut = new SpeechSynthesisUtterance(vocab.word);
            ut.lang = 'en-US'; speechSynthesis.speak(ut);
        }
    }
    
    function nextCard() { currentIndex = (currentIndex < filteredVocabs.length - 1) ? currentIndex + 1 : 0; renderCard(currentIndex, true); }
    function prevCard() { currentIndex = (currentIndex > 0) ? currentIndex - 1 : filteredVocabs.length - 1; renderCard(currentIndex, true); }
    
    function filterVocab() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        if (!query) filteredVocabs = [...allVocabs];
        else filteredVocabs = allVocabs.filter(v => (v.word && v.word.toLowerCase().includes(query)) || (v.meaning && v.meaning.toLowerCase().includes(query)));
        currentIndex = 0;
        
        if(filteredVocabs.length > 0) { 
            document.querySelector('.scene').style.display = 'block'; 
            renderCard(0, false); 
        } else { 
            document.querySelector('.scene').style.display = 'none'; 
        }
        document.getElementById('totalIndex').textContent = filteredVocabs.length;
    }

    document.addEventListener('keydown', (e) => {
        if (document.activeElement.tagName !== 'INPUT') {
            if(e.code === 'Space') { e.preventDefault(); flipCard(); }
            if(e.code === 'ArrowRight') nextCard();
            if(e.code === 'ArrowLeft') prevCard();
        }
    });
</script>