<?php
// ... Logic PHP giữ nguyên ...
$exercises = $this->model->getDictationExercises();
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="font-family: 'Poetsen One', sans-serif; background: linear-gradient(135deg, #6a62d2, #95dcf9); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            Daily Dictation
        </h1>
        <p class="lead" style="color: var(--text-muted)">Luyện nghe chép chính tả – Phương pháp hiệu quả nhất để cải thiện Listening!</p>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success text-center"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <?php foreach ($exercises as $i => $ex): 
            $userText = $_POST['user_text_' . $ex['id']] ?? '';
            $showResult = !empty($userText);
        ?>
        <div class="col-lg-9 mb-5">
            <div class="card shadow-lg border-0 rounded-4 dictation-card" style="background: var(--bg-card); color: var(--text-main);">
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #6a62d2, #95dcf9);">
                    <h3 class="mb-0">#<?php echo $i + 1; ?> - <?php echo htmlspecialchars($ex['title']); ?></h3>
                    <span class="badge bg-white text-primary fs-6 mt-2"><?php echo $ex['difficulty']; ?></span>
                </div>
                
                <div class="card-body p-5">
                    <audio controls class="w-100 mb-4 rounded shadow-sm" style="height: 50px;">
                        <source src="<?php echo $ex['audio_url']; ?>" type="audio/mpeg">
                        Trình duyệt không hỗ trợ audio.
                    </audio>

                    <form method="POST" class="dictation-form">
                        <input type="hidden" name="exercise_id" value="<?php echo $ex['id']; ?>">
                        <textarea name="user_text_<?php echo $ex['id']; ?>" class="form-control dictation-textarea mb-4" rows="8" 
                                  placeholder="Nghe kỹ và gõ lại chính xác..." 
                                  style="background: var(--bg-body); color: var(--text-main); border-color: var(--border-color);"
                                  required><?php echo htmlspecialchars($userText); ?></textarea>

                        <div class="text-center">
                            <button type="submit" class="btn btn-lg btn-primary px-5 rounded-pill shadow">
                                <i class="bi bi-check2-all"></i> Check Answer
                            </button>
                            <button type="button" class="btn btn-outline-secondary ms-3 show-answer-btn" style="color: var(--text-main); border-color: var(--border-color);">
                                Show Transcript
                            </button>
                        </div>
                    </form>

                    <?php if ($showResult): 
                        // ... Logic chấm điểm giữ nguyên ...
                        $correct = trim($ex['transcript']);
                        $user = trim($userText);
                        $correctWords = preg_split('/\s+/', strtolower($correct));
                        $userWords = preg_split('/\s+/', strtolower($user));
                        $correctCount = 0;
                        foreach ($correctWords as $word) if (in_array($word, $userWords)) $correctCount++;
                        $accuracy = count($correctWords) > 0 ? round(($correctCount / count($correctWords)) * 100) : 0;
                    ?>
                    <div class="result mt-5 p-4 rounded-4 text-white <?php echo $accuracy >= 90 ? 'bg-success' : ($accuracy >= 70 ? 'bg-warning' : 'bg-danger'); ?>">
                        <h4 class="text-center mb-0">
                            <?php if ($accuracy >= 90): ?>Tuyệt vời! 🎉<?php elseif ($accuracy >= 70): ?>Tốt lắm! 👏<?php else: ?>Cố lên nhé! 💪<?php endif; ?>
                            Điểm: <?php echo $accuracy; ?>% (<?php echo $correctCount; ?>/<?php echo count($correctWords); ?> từ đúng)
                        </h4>
                    </div>

                    <div class="comparison mt-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="text-primary">Bạn viết:</h6>
                                <div class="border p-4 rounded user-answer" style="background: var(--bg-body); color: var(--text-main); border-color: var(--border-color)!important;">
                                    <?php echo nl2br(htmlspecialchars($userText)); ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-success">Đáp án đúng:</h6>
                                <div class="border p-4 rounded correct-answer" style="background: rgba(22, 163, 74, 0.1); color: var(--text-main); border-color: green!important; display: none;">
                                    <?php echo nl2br(htmlspecialchars($ex['transcript'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.dictation-card { transition: all 0.4s; }
.dictation-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(106,98,210,0.2)!important; }
.dictation-textarea { font-size: 1.2rem; line-height: 2; font-family: 'Courier New', monospace; }
.show-answer-btn:hover { background: #6a62d2; color: white !important; border-color: #6a62d2 !important; }
.user-answer, .correct-answer { min-height: 150px; font-size: 1.1rem; }
</style>

<script>
document.querySelectorAll('.show-answer-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.card-body').querySelector('.correct-answer').style.display = 'block';
        this.disabled = true;
        this.textContent = 'Đã hiện đáp án';
    });
});
</script>