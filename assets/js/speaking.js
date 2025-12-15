document.addEventListener('DOMContentLoaded', function() {
    let mediaRecorder;
    let audioChunks = [];
    let audioBlob;
    let timerInterval;
    let seconds = 0;
    let isRecording = false;

    const recordBtn = document.getElementById('recordButton');
    const statusText = document.getElementById('statusText');
    const timerDisplay = document.getElementById('timer');
    const audioPreview = document.getElementById('audioPlayback');
    const previewContainer = document.getElementById('audioPreviewContainer');
    const recordContainer = document.getElementById('recordContainer');
    const retryBtn = document.getElementById('retryButton');
    const submitBtn = document.getElementById('submitButton');
    const resultArea = document.getElementById('resultArea');
    const aiProcessing = document.getElementById('aiProcessing');

    // --- 1. GHI ÂM ---
    recordBtn.addEventListener('click', async () => {
        if (!isRecording) { startRecording(); } else { stopRecording(); }
    });

    retryBtn.addEventListener('click', () => {
        previewContainer.classList.add('d-none');
        recordContainer.style.display = 'flex';
        statusText.textContent = "Nhấn Mic để bắt đầu nói";
        resultArea.style.display = 'none';
        timerDisplay.textContent = "00:00";
    });

    async function startRecording() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            mediaRecorder = new MediaRecorder(stream);
            audioChunks = [];
            mediaRecorder.ondataavailable = event => audioChunks.push(event.data);
            mediaRecorder.onstop = () => {
                audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                audioPreview.src = URL.createObjectURL(audioBlob);
                previewContainer.classList.remove('d-none');
                recordContainer.style.display = 'none';
                statusText.textContent = "Đã thu xong. Nghe lại hoặc nộp bài.";
            };
            mediaRecorder.start();
            isRecording = true;
            recordBtn.classList.add('recording');
            recordBtn.innerHTML = '<i class="bi bi-stop-fill"></i>';
            statusText.textContent = "Đang ghi âm...";
            startTimer();
            initVisualizer(stream);
        } catch (err) {
            alert("Vui lòng cho phép truy cập Microphone!");
        }
    }

    function stopRecording() {
        mediaRecorder.stop();
        isRecording = false;
        recordBtn.classList.remove('recording');
        recordBtn.innerHTML = '<i class="bi bi-mic-fill"></i>';
        stopTimer();
    }

    // --- 2. GỬI BÀI ---
    submitBtn.addEventListener('click', () => {
        if (!audioBlob) return;
        aiProcessing.style.display = 'flex';
        const formData = new FormData();
        formData.append('audio_file', audioBlob);
        formData.append('topic_id', document.getElementById('topicIdInput').value);

        fetch('index.php?page=speaking&action=analyze', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderResult(data.data);
            } else {
                alert("Lỗi: " + data.message);
            }
        })
        .catch(err => alert("Lỗi kết nối: " + err))
        .finally(() => { aiProcessing.style.display = 'none'; });
    });

    // --- 3. HIỂN THỊ KẾT QUẢ SONG NGỮ ---
    function renderResult(data) {
        resultArea.style.display = 'block';
        
        let score = parseFloat(data.score).toFixed(1);
        let colorClass = score >= 7.0 ? 'text-success' : (score >= 5.0 ? 'text-primary' : 'text-warning');
        let progressColor = score >= 7.0 ? 'bg-success' : (score >= 5.0 ? 'bg-primary' : 'bg-warning');

        const d = data.detailed_scores || { fluency_coherence: score, pronunciation: score, lexical_resource: score, grammatical_range: score };

        let mistakesHTML = '';
        if(data.mistakes && data.mistakes.length > 0) {
            data.mistakes.forEach(m => {
                mistakesHTML += `
                <div class="p-2 mb-2 border-bottom">
                    <div class="mb-1"><span class="text-danger text-decoration-line-through me-2">${m.original}</span> <i class="bi bi-arrow-right text-muted"></i> <span class="text-success fw-bold">${m.fixed}</span></div>
                    <div class="small text-muted fst-italic"><i class="bi bi-info-circle"></i> ${m.explanation}</div>
                </div>`;
            });
        } else {
            mistakesHTML = '<div class="text-success"><i class="bi bi-check-circle"></i> Tuyệt vời! Không tìm thấy lỗi đáng kể.</div>';
        }

        resultArea.innerHTML = `
            <div class="fade-in-up">
                <div class="card border-0 shadow-lg overflow-hidden mb-4" style="border-radius: 20px;">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-lg-4 bg-light d-flex flex-column align-items-center justify-content-center p-5 border-end">
                                <h5 class="text-uppercase text-muted fw-bold mb-3 ls-1">Band Score</h5>
                                <div class="position-relative d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                    <div style="position: absolute; width: 100%; height: 100%; border-radius: 50%; border: 10px solid #e9ecef;"></div>
                                    <div class="spinner-border ${colorClass}" role="status" style="width: 150px; height: 150px; border-width: 10px; position: absolute; animation: none; border-right-color: transparent; border-bottom-color: transparent;"></div>
                                    <h1 class="display-1 fw-bold mb-0 ${colorClass}" style="z-index: 2;">${score}</h1>
                                </div>
                            </div>
                            
                            <div class="col-lg-8 p-4 bg-white">
                                <h5 class="fw-bold mb-3 text-primary">Detailed Breakdown</h5>
                                ${renderBar('Fluency & Coherence', d.fluency_coherence, progressColor)}
                                ${renderBar('Lexical Resource', d.lexical_resource, progressColor)}
                                ${renderBar('Grammatical Range', d.grammatical_range, progressColor)}
                                ${renderBar('Pronunciation', d.pronunciation, progressColor)}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-bold text-primary">Nhận xét của AI</h5></div>
                            <div class="card-body px-4 pb-4">
                                <div class="mb-3">
                                    <h6 class="fw-bold text-dark"><i class="bi bi-translate"></i> English Feedback:</h6>
                                    <div class="bg-light p-3 rounded fst-italic text-secondary" style="line-height: 1.6;">
                                        ${data.overall_comment_en || "No comment."}
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <h6 class="fw-bold text-dark"><i class="bi bi-flag"></i> Nhận xét Tiếng Việt:</h6>
                                    <div class="bg-light p-3 rounded" style="line-height: 1.6;">
                                        ${data.overall_comment_vi || data.overall_comment}
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top">
                                    <small class="fw-bold text-muted">Câu trả lời hay hơn (Sample):</small>
                                    <div class="p-2 border rounded bg-white mt-1 fst-italic text-success">${data.better_response}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                            <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-bold text-dark">Transcript & Sửa lỗi</h5></div>
                            <div class="card-body px-4 pb-4">
                                <div class="mb-3">
                                    <small class="fw-bold text-muted">Bạn đã nói:</small>
                                    <div class="p-2 border rounded bg-light fst-italic">"${data.transcript}"</div>
                                </div>
                                <hr>
                                <h6 class="fw-bold text-danger">Các lỗi cần sửa:</h6>
                                ${mistakesHTML}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        resultArea.scrollIntoView({behavior: "smooth"});
    }

    function renderBar(label, score, color) {
        return `
        <div class="mb-2">
            <div class="d-flex justify-content-between mb-1">
                <small class="fw-bold">${label}</small>
                <small class="fw-bold text-primary">${score}</small>
            </div>
            <div class="progress" style="height: 8px; border-radius: 10px;">
                <div class="progress-bar ${color}" style="width: ${score * 10}%"></div>
            </div>
        </div>`;
    }

    function startTimer() {
        seconds = 0;
        timerInterval = setInterval(() => {
            seconds++;
            const mins = Math.floor(seconds / 60).toString().padStart(2, '0');
            const secs = (seconds % 60).toString().padStart(2, '0');
            timerDisplay.innerText = `${mins}:${secs}`;
        }, 1000);
    }
    function stopTimer() { clearInterval(timerInterval); }

    function initVisualizer(stream) {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const analyser = audioCtx.createAnalyser();
        const source = audioCtx.createMediaStreamSource(stream);
        source.connect(analyser);
        analyser.fftSize = 256;
        const bufferLength = analyser.frequencyBinCount;
        const dataArray = new Uint8Array(bufferLength);
        const canvas = document.getElementById('visualizer');
        if(!canvas) return; 
        const canvasCtx = canvas.getContext('2d');

        function draw() {
            if(!isRecording) return;
            requestAnimationFrame(draw);
            analyser.getByteFrequencyData(dataArray);
            canvasCtx.fillStyle = 'rgba(255, 255, 255, 0.2)';
            canvasCtx.clearRect(0, 0, canvas.width, canvas.height);
            const barWidth = (canvas.width / bufferLength) * 2.5;
            let barHeight;
            let x = 0;
            for(let i = 0; i < bufferLength; i++) {
                barHeight = dataArray[i] / 2;
                canvasCtx.fillStyle = `rgb(106, 98, 210)`;
                canvasCtx.fillRect(x, canvas.height - barHeight, barWidth, barHeight);
                x += barWidth + 1;
            }
        }
        draw();
    }
});