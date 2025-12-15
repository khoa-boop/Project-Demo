<?php 
$level = isset($level) ? $level : 'A1'; 
$tests = isset($tests) ? $tests : [];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($level) ?> Topics - EngVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>

<?php include 'includes/header.php'; ?>

<style>
    /* Dark Mode Overrides */
    .page-title { color: var(--text-main); }
    
    .topic-item {
        background: var(--bg-card); /* Theme aware */
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        text-decoration: none;
        color: var(--text-main); /* Theme aware */
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px var(--shadow-color);
    }
    .topic-item:hover {
        transform: translateX(5px);
        border-color: var(--primary-color);
        box-shadow: 0 10px 25px rgba(106, 98, 210, 0.15);
    }
    
    .topic-thumb {
        width: 100px; height: 70px;
        border-radius: 12px;
        object-fit: cover;
        margin-right: 20px;
        background: var(--bg-body);
        border: 1px solid var(--border-color);
    }
    
    .btn-read {
        width: 40px; height: 40px; border-radius: 50%;
        background: var(--bg-body); color: var(--text-muted);
        display: flex; align-items: center; justify-content: center;
        margin-left: auto; transition: 0.3s;
        border: 1px solid var(--border-color);
    }
    .topic-item:hover .btn-read { background: var(--primary-color); color: white; border-color: var(--primary-color); }

    /* Tips Card */
    .tips-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        color: var(--text-main);
    }
    
    /* Back Button */
    .btn-back-custom {
        background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-color);
    }
    .btn-back-custom:hover { border-color: var(--primary-color); color: var(--primary-color); }
</style>

<div style="height: 80px;"></div>

<div class="container py-5">
    
    <div class="d-flex align-items-center mb-5">
        <a href="index.php?page=reading" class="btn btn-back-custom rounded-circle shadow-sm me-3" style="width: 45px; height: 45px; display:flex; align-items:center; justify-content:center;">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <span class="badge bg-primary bg-opacity-10 text-primary mb-1 text-uppercase">Level <?= htmlspecialchars($level) ?></span>
            <h2 class="fw-bold mb-0 page-title" style="font-family: 'Outfit', sans-serif;">Select a Reading Topic</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <?php if (empty($tests)): ?>
                <div class="alert alert-warning rounded-4 text-center p-4">
                    <i class="bi bi-emoji-frown fs-1 d-block mb-3"></i>
                    <h5>Chưa có bài đọc nào cho level này!</h5>
                    <p>Vui lòng chọn level khác hoặc quay lại sau.</p>
                </div>
            <?php else: ?>
                <?php foreach ($tests as $t): ?>
                <a href="index.php?page=reading&id=<?= $t['id'] ?>" class="topic-item">
                    <img src="assets/reading_thumbnails/<?= htmlspecialchars($t['thumbnail']) ?>" 
                         class="topic-thumb" 
                         onerror="this.src='assets/images/default_reading.png'">
                    
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1" style="font-family: 'Outfit', sans-serif;"><?= htmlspecialchars($t['title']) ?></h5>
                        <div class="d-flex align-items-center gap-3 small" style="color: var(--text-muted);">
                            <span><i class="bi bi-file-text me-1"></i> <?= $t['word_count'] ?> words</span>
                            <span><i class="bi bi-clock me-1"></i> ~<?= ceil($t['word_count']/150) ?> min</span>
                        </div>
                    </div>
                    
                    <div class="btn-read">
                        <i class="bi bi-chevron-right"></i>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top tips-card" style="top: 100px;">
                <h5 class="fw-bold mb-3" style="font-family: 'Outfit', sans-serif;">Reading Tips</h5>
                <ul class="list-unstyled small mb-0" style="color: var(--text-muted);">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Read the title and predict content.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Skim for main ideas first.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Scan for specific details.</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Don't worry about every unknown word.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>