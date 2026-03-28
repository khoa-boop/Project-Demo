<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    /* Dark Mode Overrides */
    .grammar-title { color: var(--text-main); }
    
    .accordion-button {
        background-color: var(--bg-card) !important;
        color: var(--text-main) !important;
        border: 1px solid var(--border-color);
    }
    .accordion-button:not(.collapsed) {
        background-color: var(--bg-body) !important;
        color: var(--primary-color) !important;
        box-shadow: none;
    }
    
    .accordion-body-custom {
        background-color: var(--bg-body);
        color: var(--text-main);
    }

    .grammar-card { 
        background-color: var(--bg-card) !important; 
        border: 1px solid var(--border-color) !important;
        transition: all 0.3s ease; 
        border-radius: 16px; 
    }
    .grammar-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 15px 30px rgba(106, 98, 210, 0.15) !important; 
        border-color: var(--primary-color) !important;
    }
    
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

<div class="container py-5">
    
    <div style="height: 50px;"></div>

    <div class="text-center mb-5 animate__animated animate__fadeInDown">
        <span class="badge bg-success bg-opacity-10 text-success mb-2 px-3 py-2 rounded-pill fw-bold">
            📚 Master the Rules
        </span>
        <h1 class="display-4 fw-bold grammar-title" style="font-family: 'Outfit', sans-serif;">
            Grammar <span style="background: linear-gradient(135deg, #00b894, #0984e3); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Library</span>
        </h1>
        <p class="lead" style="color: var(--text-muted)">Thư viện ngữ pháp toàn diện với ví dụ và bài tập thực hành.</p>
    </div>

    <div class="accordion" id="grammarAccordion">
        <?php 
        $categoryTitles = [
            'Tenses' => ['icon' => 'bi-clock-history', 'color' => 'primary', 'title' => 'Tenses (Các thì)'],
            'Parts of Speech' => ['icon' => 'bi-tags-fill', 'color' => 'success', 'title' => 'Parts of Speech (Từ loại)'],
            'Sentence Structure' => ['icon' => 'bi-bricks', 'color' => 'warning', 'title' => 'Sentence Structure (Cấu trúc câu)'],
            'Articles and Determiners' => ['icon' => 'bi-chat-quote-fill', 'color' => 'info', 'title' => 'Articles (Mạo từ)'],
        ];

        // Lấy danh sách category thực tế từ DB
        $activeCategories = array_unique(array_column($grammarList, 'category'));
        
        $i = 0;
        foreach ($activeCategories as $category): 
            $meta = $categoryTitles[$category] ?? ['icon' => 'bi-book', 'color' => 'secondary', 'title' => $category];
            $items = array_filter($grammarList, fn($item) => $item['category'] === $category);
            
            if (empty($items)) continue; 
            
            $collapseId = "collapse_" . md5($category);
            $headingId = "heading_" . md5($category);
        ?>
            <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden animate__animated animate__fadeInUp" style="animation-delay: <?= $i * 0.1 ?>s; background: transparent;">
                <h2 class="accordion-header" id="<?= $headingId ?>">
                    <button class="accordion-button <?php echo $i !== 0 ? 'collapsed' : ''; ?> fw-bold py-3" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#<?= $collapseId ?>" 
                            aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>" 
                            aria-controls="<?= $collapseId ?>">
                        <span class="icon-box me-3 bg-<?= $meta['color'] ?> bg-opacity-10 text-<?= $meta['color'] ?> rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi <?= $meta['icon'] ?>"></i>
                        </span>
                        <?= $meta['title'] ?>
                        <span class="badge bg-light text-secondary ms-3 rounded-pill border"><?= count($items) ?> bài</span>
                    </button>
                </h2>
                <div id="<?= $collapseId ?>" class="accordion-collapse collapse <?php echo $i === 0 ? 'show' : ''; ?>" aria-labelledby="<?= $headingId ?>" data-bs-parent="#grammarAccordion">
                    <div class="accordion-body accordion-body-custom p-4">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                            <?php foreach ($items as $grammar): ?>
                                <div class="col">
                                    <a href="index.php?page=grammar&action=detail&id=<?= $grammar['id'] ?>" class="text-decoration-none">
                                        <div class="card h-100 border-0 shadow-sm grammar-card">
                                            <div class="card-body p-4">
                                                <h5 class="fw-bold mb-2" style="color: var(--text-main);"><?= htmlspecialchars($grammar['title']) ?></h5>
                                                <p class="small mb-0 text-truncate-2" style="color: var(--text-muted);">
                                                    <?= htmlspecialchars($grammar['description']) ?>
                                                </p>
                                                <div class="mt-3 text-end">
                                                    <span class="text-primary small fw-bold">Học ngay <i class="bi bi-arrow-right"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php $i++; endforeach; ?>
    </div>
</div>