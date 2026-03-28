<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div style="height: 100px;"></div>

<style>
    /* Dark Mode Overrides cho trang Detail */
    .detail-container { max-width: 1600px; margin: 0 auto; }
    .grammar-detail-card { background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-color); }
    .section-title { color: var(--text-main) !important; }
    .content-text { color: var(--text-muted) !important; }

    /* Override Background Opacity Classes */
    .bg-success-subtle-custom { background-color: rgba(25, 135, 84, 0.1); border-color: rgba(25, 135, 84, 0.3) !important; }
    .bg-danger-subtle-custom { background-color: rgba(220, 53, 69, 0.1); border-color: rgba(220, 53, 69, 0.3) !important; }
    .bg-primary-subtle-custom { background-color: rgba(13, 110, 253, 0.1); border-color: rgba(13, 110, 253, 0.3) !important; }
    
    code { color: var(--primary-color); }

    /* Practice Area */
    #practiceArea { background: var(--bg-body) !important; border-color: var(--border-color) !important; }
    .practice-question-card { background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-main); }
    
    /* Admin Tools */
    .admin-tools-card { background: var(--bg-card); border: 1px solid var(--border-color); }
    .breadcrumb-link { color: var(--text-muted); }
    .breadcrumb-link:hover { color: var(--primary-color); }
    .icon-circle-small { width: 35px; height: 35px; background: var(--bg-body); color: var(--text-main); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-color); }
</style>

<div class="container-fluid px-md-5 py-4 detail-container">
    
    <?php if (!empty($grammarList) && is_array($grammarList)): $lesson = $grammarList[0]; ?>
    
    <div class="d-flex align-items-center mb-4 border-bottom pb-3" style="border-color: var(--border-color)!important;">
        <a href="index.php?page=grammar" class="text-decoration-none fw-bold d-flex align-items-center breadcrumb-link">
            <div class="icon-circle-small me-2"><i class="bi bi-arrow-left"></i></div>
            <span>Quay lại Thư viện</span>
        </a>
        <span class="mx-3" style="color: var(--text-muted)">/</span>
        <span style="color: var(--text-muted)"><?php echo htmlspecialchars($lesson['category']); ?></span>
    </div>

    <div class="row g-4">
        <div class="<?php echo $isAdmin ? 'col-lg-9' : 'col-lg-12'; ?>">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 grammar-detail-card">
                
                <div class="position-relative">
                    <div style="height: 250px; background: linear-gradient(135deg, #6a62d2, #8e44ad); overflow: hidden;">
                        <?php if (!empty($lesson['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($lesson['image_url']); ?>" class="w-100 h-100 object-fit-cover opacity-50">
                        <?php endif; ?>
                    </div>
                    <div class="position-absolute bottom-0 start-0 p-4 p-md-5 w-100" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                        <span class="badge bg-warning text-dark mb-2 shadow-sm">
                            <i class="bi bi-bookmark-star-fill me-1"></i> <?php echo htmlspecialchars($lesson['category']); ?>
                        </span>
                        <h1 class="text-white fw-bold mb-0 display-4"><?php echo htmlspecialchars($lesson['title']); ?></h1>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    <div class="mb-5">
                        <h4 class="fw-bold mb-3 section-title"><i class="bi bi-info-circle-fill text-primary me-2"></i>Định nghĩa</h4>
                        <p class="lead content-text"><?php echo nl2br(htmlspecialchars($lesson['description'])); ?></p>
                    </div>

                    <div class="mb-5">
                        <h4 class="fw-bold mb-4 section-title"><i class="bi bi-bricks text-success me-2"></i>Cấu trúc</h4>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="p-3 bg-success-subtle-custom rounded border">
                                    <strong class="text-success d-block mb-2">(+) Khẳng định</strong>
                                    <code><?php echo nl2br(htmlspecialchars($lesson['affirmative'])); ?></code>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-danger-subtle-custom rounded border">
                                    <strong class="text-danger d-block mb-2">(-) Phủ định</strong>
                                    <code><?php echo nl2br(htmlspecialchars($lesson['negative'])); ?></code>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-primary-subtle-custom rounded border">
                                    <strong class="text-primary d-block mb-2">(?) Nghi vấn</strong>
                                    <code><?php echo nl2br(htmlspecialchars($lesson['question'])); ?></code>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="alert alert-warning h-100 border-0 shadow-sm" style="background: rgba(255, 193, 7, 0.1); color: var(--text-main);">
                                <h6 class="fw-bold text-warning"><i class="bi bi-lightbulb-fill me-2"></i>Dấu hiệu</h6>
                                <small><?php echo nl2br(htmlspecialchars($lesson['signs'])); ?></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info h-100 border-0 shadow-sm" style="background: rgba(13, 202, 240, 0.1); color: var(--text-main);">
                                <h6 class="fw-bold text-info"><i class="bi bi-pencil-fill me-2"></i>Lưu ý</h6>
                                <small><?php echo nl2br(htmlspecialchars($lesson['notes'])); ?></small>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-4 p-4 p-md-5 border" id="practiceArea">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box bg-dark text-white me-3" style="width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="bi bi-ui-checks"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 section-title">Bài tập thực hành</h3>
                                <small class="text-muted">Chọn đáp án đúng nhất cho mỗi câu hỏi</small>
                            </div>
                        </div>
                        
                        <?php if (empty($questions)): ?>
                            <div class="alert alert-warning">Chưa có câu hỏi cho bài học này.</div>
                        <?php else: ?>
                            
                            <form method="POST" action="index.php?page=grammar&action=detail&id=<?= $lesson['id'] ?>#practiceArea">
                                
                                <?php foreach ($questions as $idx => $q): 
                                    $userSelected = $userAnswers[$idx] ?? -1;
                                    $isCorrect = ($isSubmitted && (int)$userSelected === (int)$q['correct']);
                                    // Xác định màu viền thẻ
                                    $cardBorder = $isSubmitted ? ($isCorrect ? 'border-success' : 'border-danger') : 'border-light';
                                ?>
                                    <div class="card mb-4 shadow-sm border <?= $cardBorder ?> practice-question-card">
                                        <div class="card-body p-4">
                                            <h5 class="fw-bold mb-3" style="color: var(--text-main);">
                                                <span class="text-primary me-2">Câu <?= $idx + 1 ?>:</span> 
                                                <?= htmlspecialchars($q['question']) ?>
                                            </h5>

                                            <div class="row g-3">
                                                <?php foreach ($q['options'] as $optIdx => $option): 
                                                    // Logic màu sắc đáp án
                                                    $rowClass = '';
                                                    if ($isSubmitted) {
                                                        if ($optIdx == $q['correct']) $rowClass = 'bg-success bg-opacity-25 border-success';
                                                        elseif ($optIdx == $userSelected && !$isCorrect) $rowClass = 'bg-danger bg-opacity-25 border-danger';
                                                    }
                                                ?>
                                                    <div class="col-md-6">
                                                        <label class="d-flex align-items-center p-3 border rounded h-100 <?= $rowClass ?>" style="cursor: pointer; transition: 0.2s;">
                                                            <input type="radio" name="q_<?= $idx ?>" value="<?= $optIdx ?>" class="form-check-input me-3" 
                                                                <?= ($userSelected == $optIdx) ? 'checked' : '' ?> 
                                                                <?= $isSubmitted ? 'disabled' : '' ?> required>
                                                            <span class="fw-medium"><?= htmlspecialchars($option) ?></span>
                                                            
                                                            <?php if ($isSubmitted && $optIdx == $q['correct']): ?>
                                                                <i class="bi bi-check-circle-fill text-success ms-auto fs-5"></i>
                                                            <?php elseif ($isSubmitted && $optIdx == $userSelected && !$isCorrect): ?>
                                                                <i class="bi bi-x-circle-fill text-danger ms-auto fs-5"></i>
                                                            <?php endif; ?>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <?php if ($isSubmitted): ?>
                                                <div class="mt-3 p-3 bg-light rounded border border-start border-4 border-info">
                                                    <small class="fw-bold text-info"><i class="bi bi-lightbulb me-1"></i> Giải thích:</small>
                                                    <div class="text-muted fst-italic mt-1"><?= htmlspecialchars($q['explanation']) ?></div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                    <?php if (!$isSubmitted): ?>
                                        <button type="submit" name="submit_practice" class="btn btn-primary btn-lg rounded-pill px-5 shadow fw-bold">
                                            <i class="bi bi-send-check me-2"></i> Nộp bài
                                        </button>
                                    <?php else: ?>
                                        <div class="me-auto">
                                            <h4 class="fw-bold mb-0">
                                                Kết quả: <span class="<?= ($score/$totalQuestions >= 0.5) ? 'text-success' : 'text-danger' ?>"><?= $score ?>/<?= $totalQuestions ?></span>
                                            </h4>
                                        </div>
                                        <a href="index.php?page=grammar&action=detail&id=<?= $lesson['id'] ?>#practiceArea" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                                            <i class="bi bi-arrow-counterclockwise me-2"></i> Làm lại
                                        </a>
                                    <?php endif; ?>
                                </div>

                            </form>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <?php if ($isAdmin): ?>
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 sticky-top admin-tools-card" style="top: 100px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-uppercase mb-3" style="color: var(--text-muted)">Admin Tools</h6>
                    <div class="d-grid gap-2">
                        <a href="index.php?page=grammar" class="btn btn-warning text-white fw-bold">
                            <i class="bi bi-pencil me-2"></i> Về trang Admin để sửa
                        </a>
                        <a href="index.php?page=grammar&action=delete_grammar&id=<?= $lesson['id'] ?>" class="btn btn-outline-danger fw-bold" onclick="return confirm('Xóa bài này?')">
                            <i class="bi bi-trash me-2"></i> Xóa bài
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
    <?php endif; ?>
</div>