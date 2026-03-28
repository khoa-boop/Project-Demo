document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('writingForm');
    const essayContent = document.getElementById('essayContent');
    const wordCountDisplay = document.getElementById('wordCount');
    const timerDisplay = document.getElementById('timer');
    const loading = document.getElementById('aiLoading');
    const resultArea = document.getElementById('resultArea');
    const topicIdInput = document.getElementById('topicId');

    // 1. TIMER LOGIC
    const DEFAULT_TIME = 40 * 60; 
    let timeLeft = DEFAULT_TIME;
    let timerInterval;

    function startTimer() {
        if(timerInterval) clearInterval(timerInterval);
        timeLeft = DEFAULT_TIME;
        updateTimerDisplay();
        timerInterval = setInterval(() => {
            if (timeLeft > 0) {
                timeLeft--;
                updateTimerDisplay();
            } else {
                clearInterval(timerInterval);
                alert("Time's up!");
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        if(!timerDisplay) return;
        const mins = Math.floor(timeLeft / 60);
        const secs = timeLeft % 60;
        timerDisplay.innerText = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        if(timeLeft < 300) {
            timerDisplay.parentElement.classList.replace('text-danger', 'text-white');
            timerDisplay.parentElement.classList.add('bg-danger');
        } else {
            timerDisplay.parentElement.classList.replace('text-white', 'text-danger');
            timerDisplay.parentElement.classList.remove('bg-danger');
        }
    }
    startTimer();

    // 2. WORD COUNT
    if(essayContent) {
        essayContent.addEventListener('input', function() {
            const count = this.value.trim() ? this.value.trim().split(/\s+/).length : 0;
            if(wordCountDisplay) wordCountDisplay.textContent = count;
        });
    }

    // 3. SUBMIT (FIX LỖI CỘNG ĐIỂM 2 LẦN)
    if (form) {
        // Sử dụng onsubmit thay vì addEventListener để tránh trùng lặp sự kiện
        form.onsubmit = function(e) {
            e.preventDefault();
            
            // 1. Chặn nếu đang xử lý
            if (loading && loading.style.display === 'flex') return;

            const content = essayContent.value.trim();
            const topicId = topicIdInput ? topicIdInput.value : '';
            const submitBtn = form.querySelector('button[type="submit"]');

            if (content.length < 20) {
                alert("Bài viết quá ngắn. Hãy viết ít nhất 20 từ.");
                return;
            }

            // 2. Khóa nút submit ngay lập tức để tránh bấm đúp
            if(submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending...';
            }

            if(loading) loading.style.display = 'flex';
            if(resultArea) {
                resultArea.innerHTML = '';
                resultArea.style.display = 'none';
            }

            const formData = new FormData();
            formData.append('topic_id', topicId);
            formData.append('essay_content', content);
            
            const q = document.getElementById('topicQuestion');
            const t = document.getElementById('topicType');
            if(q) formData.append('topic_question', q.value);
            if(t) formData.append('topic_type', t.value);

            // GỌI API
            fetch('index.php?page=writing_submit', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try { return JSON.parse(text); } 
                catch (e) { throw new Error("Lỗi Server: " + text); }
            }))
            .then(data => {
                loading.style.display = 'none';
                
                // Mở khóa nút submit (nếu muốn cho làm lại)
                if(submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-send-check-fill me-2"></i> Submit & Check';
                }

                if (data.success) {
                    // --- LƯU KẾT QUẢ VÀO DATABASE ---
                    const aiScore = parseFloat(data.data.overall_score || 0);
                    
                    fetch('index.php?page=save_result', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            item_id: topicId,
                            skill: 'writing',
                            score: aiScore,
                            total: 9.0
                        })
                    })
                    .then(res => res.json())
                    .then(saved => {
                        if(saved.success) {
                            console.log('Saved +50XP'); 
                            // Không alert ở đây nữa để tránh popup phiền phức
                        }
                    });
                    // --------------------------------

                    renderResult(data.data);
                } else {
                    alert("Lỗi: " + (data.message || "Không thể chấm bài."));
                }
            })
            .catch(err => {
                loading.style.display = 'none';
                if(submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-send-check-fill me-2"></i> Submit & Check';
                }
                console.error(err);
                alert("Lỗi kết nối: " + err.message);
            });
        };
        }

    // 4. RENDER RESULT
    function renderResult(data) {
        if(!resultArea) return;
        resultArea.style.display = 'block';

        const score = parseFloat(data.overall_score || 0).toFixed(1);
        const percent = (score / 9.0) * 360; 
        const criteria = data.criteria || {};
        const mistakes = data.mistakes || [];

        const formatText = (t) => t ? t.replace(/\n/g, '<br>') : '';

        let mistakesHtml = '';
        if (mistakes.length > 0) {
            mistakesHtml = `<div class="mt-4"><h5 class="fw-bold text-danger mb-3"><i class="bi bi-bug-fill"></i> Corrections & Explanations</h5>`;
            mistakes.forEach(m => {
                mistakesHtml += `
                <div class="mistake-card">
                    <div>
                        <span class="mistake-original">${m.original}</span>
                        <i class="bi bi-arrow-right mistake-arrow"></i>
                        <span class="mistake-fixed">${m.fixed}</span>
                    </div>
                    <span class="mistake-explain"><i class="bi bi-info-circle me-1"></i> ${m.explanation}</span>
                </div>`;
            });
            mistakesHtml += `</div>`;
        } else {
            mistakesHtml = `<div class="alert alert-success mt-3"><i class="bi bi-check-circle"></i> Great job! No major mistakes found.</div>`;
        }

        const html = `
        <div class="result-container">
            <div class="score-card">
                <div class="score-circle" style="--percent: ${percent}deg">
                    <div class="score-inner">
                        <span class="score-val">${score}</span>
                        <span class="score-label">Overall</span>
                    </div>
                </div>
                
                <div class="criteria-grid">
                    <div class="criteria-item">
                        <span class="crit-label">Task Response</span>
                        <span class="crit-score">${criteria.task_response || '-'}</span>
                    </div>
                    <div class="criteria-item">
                        <span class="crit-label">Coherence</span>
                        <span class="crit-score">${criteria.coherence || '-'}</span>
                    </div>
                    <div class="criteria-item">
                        <span class="crit-label">Lexical</span>
                        <span class="crit-score">${criteria.lexical || '-'}</span>
                    </div>
                    <div class="criteria-item">
                        <span class="crit-label">Grammar</span>
                        <span class="crit-score">${criteria.grammar || '-'}</span>
                    </div>
                </div>
            </div>

            <div class="feedback-card">
                <div class="section-title" style="color: #3498db;">
                    <i class="bi bi-chat-square-quote-fill"></i> Feedback (Nhận xét)
                </div>
                <ul class="nav nav-tabs mb-3" id="fbTab" role="tablist">
                    <li class="nav-item"><button class="nav-link active fw-bold" data-bs-toggle="tab" data-bs-target="#fb-vi" type="button">Tiếng Việt</button></li>
                    <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#fb-en" type="button">English</button></li>
                </ul>
                <div class="tab-content text-content">
                    <div class="tab-pane fade show active" id="fb-vi">${formatText(data.feedback_vi)}</div>
                    <div class="tab-pane fade" id="fb-en">${formatText(data.feedback_en)}</div>
                </div>
            </div>

            <div class="feedback-card" style="border-left-color: #ff6b6b;">
                ${mistakesHtml}
            </div>

            <div class="improved-card">
                <div class="section-title" style="color: #2ecc71;">
                    <i class="bi bi-stars"></i> Improved Version
                </div>
                <div class="improved-content" id="improvedText">${formatText(data.improved_version)}</div>
                <div class="mt-3 text-end">
                    <button class="btn btn-sm btn-outline-success rounded-pill" onclick="copyImproved()">
                        <i class="bi bi-clipboard"></i> Copy
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-center gap-3 mt-4 mb-5">
                <button id="btnEdit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm"><i class="bi bi-pencil-square me-2"></i>Edit & Resubmit</button>
                <button id="btnReset" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold shadow-sm"><i class="bi bi-arrow-counterclockwise me-2"></i>Reset Timer</button>
            </div>
        </div>`;

        resultArea.innerHTML = html;
        resultArea.scrollIntoView({ behavior: 'smooth', block: 'start' });

        // Gắn lại sự kiện cho các nút Edit/Reset vừa được render
        const btnEdit = document.getElementById('btnEdit');
        const btnReset = document.getElementById('btnReset');

        if(btnEdit) {
            btnEdit.addEventListener('click', () => {
                document.querySelector('.editor-panel').scrollIntoView({ behavior: 'smooth' });
                essayContent.focus();
            });
        }
        
        if(btnReset) {
            btnReset.addEventListener('click', () => {
                if(confirm("Clear essay and reset?")) {
                    essayContent.value = '';
                    wordCountDisplay.textContent = '0';
                    resultArea.style.display = 'none';
                    startTimer();
                    document.querySelector('.editor-panel').scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    }

    window.copyImproved = function() {
        const text = document.getElementById('improvedText').innerText;
        navigator.clipboard.writeText(text).then(() => alert('Copied!'));
    };
});