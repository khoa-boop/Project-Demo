<?php
// 1. XỬ LÝ SESSION
$msg = $_SESSION['flash_msg'] ?? null;
unset($_SESSION['flash_msg']);

// 2. AVATAR HỆ THỐNG
$systemAvatars = [
    'https://cdn-icons-png.flaticon.com/512/4333/4333609.png',
    'https://cdn-icons-png.flaticon.com/512/4140/4140048.png',
    'https://cdn-icons-png.flaticon.com/512/4333/4333607.png',
    'https://cdn-icons-png.flaticon.com/512/4140/4140047.png',
    'https://cdn-icons-png.flaticon.com/512/1999/1999625.png',
    'https://cdn-icons-png.flaticon.com/512/4140/4140039.png',
    'https://cdn-icons-png.flaticon.com/512/4712/4712027.png',
    'https://cdn-icons-png.flaticon.com/512/4712/4712109.png',
];

// --- [3. LOGIC TÍNH TOÁN TIẾN ĐỘ (QUAN TRỌNG)] ---
$xpReqs = [
    'A1' => 0, 
    'A2' => 500, 
    'B1' => 1500, 
    'B2' => 3000, 
    'C1' => 5000, 
    'C2' => 8000
];

$levels = array_keys($xpReqs); 
$currentLvl = !empty($user['current_level']) ? $user['current_level'] : 'A1';
$currentXP = !empty($user['xp']) ? floatval($user['xp']) : 0;

$currentIndex = array_search($currentLvl, $levels);
$nextIndex = $currentIndex + 1;

// Biến mặc định
$isMax = false;
$nextLevel = 'Unknown';
$reqXP = 9999;
$percent = 0;
$barColor = 'linear-gradient(90deg, #4e54c8, #8f94fb)'; // Màu xanh mặc định

// XỬ LÝ LOGIC
if ($currentLvl === 'C2') {
    // --- ĐÃ MAX LEVEL ---
    $isMax = true;
    $nextLevel = 'Hoàn thành';
    $reqXP = $xpReqs['C2']; 
    $percent = 100;
} elseif (isset($levels[$nextIndex])) {
    // --- ĐANG LEO RANK ---
    $nextLevel = $levels[$nextIndex];
    $targetXP = $xpReqs[$nextLevel]; // XP đích (Ví dụ: lên A2 cần 500)
    
    // Lấy XP mốc của level hiện tại để làm đáy (Ví dụ: A1 là 0, C1 là 5000)
    $baseXP = $xpReqs[$currentLvl]; 
    
    // Tính khoảng cách chặng này
    $range = $targetXP - $baseXP; 
    
    // Tính XP đã cày được trong chặng này
    $gained = $currentXP - $baseXP;

    // Tính % hiển thị
    if ($range > 0) {
        $percent = ($gained / $range) * 100;
    } else {
        $percent = 0;
    }
    $percent = max(0, min(100, $percent)); // Giới hạn 0-100

    $reqXP = $targetXP; // Để hiển thị ra ngoài

    // Hiệu ứng màu đặc biệt cho chặng cuối (C1 -> C2)
    if ($currentLvl === 'C1') {
        $barColor = 'linear-gradient(90deg, #8e44ad, #c0392b)'; 
    }
}

// Kiểm tra khóa bài thi
$isLocked = ($currentXP < $reqXP) && !$isMax;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EngVerse</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        /* --- CSS GIỮ NGUYÊN NHƯ CŨ --- */
        :root {
            --theme-purple: #6a62d2;
            --theme-bg-soft: #f8f9fc;
            --bg-card: #ffffff;
            --text-main: #2d3436;
            --text-muted: #6c757d;
            --border-color: #eee;
            --card-border: rgba(0,0,0,0.02);
            --input-bg: #f8f9fa;
            --badge-bg: #f8f9fa;
            --modal-bg: #ffffff;
        }

        [data-theme="dark"] {
            --theme-bg-soft: #0f172a;
            --bg-card: #1e293b;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --card-border: #334155;
            --input-bg: #0f172a;
            --badge-bg: #334155;
            --modal-bg: #1e293b;
        }
        
        body { background-color: var(--theme-bg-soft); font-family: 'Be Vietnam Pro', sans-serif; color: var(--text-main); transition: background 0.3s; }
        
        .nav-pills { background-color: var(--bg-card); padding: 5px; border-radius: 50px; display: inline-flex; border: 1px solid var(--border-color); }
        .nav-pills .nav-link { color: var(--text-muted) !important; font-weight: 600; padding: 10px 30px; border-radius: 50px; margin: 0; transition: all 0.3s; }
        .nav-pills .nav-link:hover { background-color: var(--theme-bg-soft); color: var(--theme-purple) !important; }
        .nav-pills .nav-link.active { background-color: var(--theme-purple) !important; color: #fff !important; font-weight: 700; box-shadow: 0 4px 15px rgba(106, 98, 210, 0.4); }

        .profile-card { background: var(--bg-card); border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; text-align: center; padding: 40px 20px; height: 100%; border: 1px solid var(--card-border); }
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; border: 4px solid var(--theme-bg-soft); object-fit: cover; box-shadow: 0 8px 20px rgba(0,0,0,0.1); margin-bottom: 15px; }
        
        .stat-card-modern { background: var(--bg-card); border-radius: 20px; padding: 25px; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0,0,0,0.03); border: 1px solid var(--card-border); cursor: pointer; position: relative; overflow: hidden; height: 100%; display: flex; align-items: center; }
        .stat-card-modern:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(106, 98, 210, 0.15); border-color: var(--theme-purple); }
        .icon-square { width: 55px; height: 55px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-right: 20px; background: var(--theme-bg); color: var(--theme-color); }

        .level-card { background: var(--bg-card); border-radius: 20px; padding: 20px; border: 1px solid var(--card-border); margin-bottom: 20px; }
        
        .avatar-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(60px, 1fr)); gap: 10px; margin-top: 15px; }
        .sys-avatar-option { width: 60px; height: 60px; border-radius: 50%; cursor: pointer; border: 3px solid transparent; transition: 0.2s; background: var(--theme-bg-soft); padding: 2px; }
        .sys-avatar-option.selected { border-color: var(--theme-purple); box-shadow: 0 0 0 3px rgba(106, 98, 210, 0.2); transform: scale(1.05); }
        .preview-box { width: 120px; height: 120px; border-radius: 50%; border: 4px solid var(--bg-card); box-shadow: 0 5px 15px rgba(0,0,0,0.1); object-fit: cover; margin-bottom: 10px; }

        .form-control, .form-select { background-color: var(--input-bg) !important; color: var(--text-main) !important; border: 1px solid var(--border-color) !important; }
        .form-control:focus, .form-select:focus { border-color: var(--theme-purple) !important; box-shadow: none; }
        .mini-stat-box { background: var(--input-bg); border: 1px solid var(--border-color); border-radius: 16px; padding: 15px; width: 50%; }

        .modal-content { background-color: var(--modal-bg); border: 1px solid var(--border-color); border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .modal-header { display: none; }
        .modal-body { color: var(--text-main) !important; }
        .btn-close-float { position: absolute; top: 20px; right: 20px; z-index: 100; background: var(--input-bg); border-radius: 50%; padding: 0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 1px solid var(--border-color); transition: 0.2s; color: var(--text-main); }
        .btn-close-float:hover { background: var(--theme-purple); color: white; transform: rotate(90deg); }
        body.modal-open-fullscreen nav.navbar, body.modal-open-fullscreen header { display: none !important; }
    </style>
</head>
<body>

<div style="height: 80px;"></div>

<div class="container pb-5">
    
    <?php if ($msg): ?>
        <div id="flash-alert" class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i> 
                <strong><?= $msg['text'] ?></strong> </div>
        </div>
        <script>setTimeout(function(){ let a = document.getElementById('flash-alert'); if(a) new bootstrap.Alert(a).close(); }, 5000);</script>
    <?php endif; ?>

    <div class="d-flex justify-content-center mb-4">
        <ul class="nav nav-pills" id="pills-tab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="tab-overview" data-bs-toggle="pill" data-bs-target="#overview" type="button" onclick="toggleLayout('overview')">
                    <i class="bi bi-bar-chart-fill me-2"></i>Thống kê
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="tab-settings" data-bs-toggle="pill" data-bs-target="#settings" type="button" onclick="toggleLayout('settings')">
                    <i class="bi bi-gear-fill me-2"></i>Cài đặt
                </button>
            </li>
        </ul>
    </div>

    <div class="row g-4">
        <div class="col-lg-4 fade show" id="profileCol">
            <div class="profile-card">
                <img src="<?= !empty($user['avatar']) ? htmlspecialchars($user['avatar']) : $systemAvatars[0] ?>" class="profile-avatar" alt="Avatar">
                
                <h4 class="fw-bold mb-1" style="color: var(--text-main);"><?= htmlspecialchars($user['username']) ?></h4>
                
                <div class="mb-2">
                    <span class="badge rounded-pill px-3 py-2 border" style="background: var(--badge-bg); color: var(--text-muted); border-color: var(--border-color)!important;">
                        <?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Học viên' ?>
                    </span>
                </div>

                <div class="d-flex justify-content-center gap-2 mb-4 mt-3">
                    <div class="text-center px-3 py-2 rounded-3 border" style="background: var(--input-bg); min-width: 100px;">
                        <small class="d-block text-muted fw-bold" style="font-size: 0.65rem;">HIỆN TẠI</small>
                        <span class="fw-bold text-primary fs-5"><?= htmlspecialchars($currentLvl) ?></span>
                    </div>
                    <div class="text-center px-3 py-2 rounded-3 border" style="background: var(--input-bg); min-width: 100px;">
                        <small class="d-block text-muted fw-bold" style="font-size: 0.65rem;">MỤC TIÊU</small>
                        <span class="fw-bold text-success fs-5">
                            <i class="bi bi-crosshair me-1 small"></i>
                            <?= !empty($user['target_level']) ? htmlspecialchars($user['target_level']) : 'A1' ?>
                        </span>
                    </div>
                </div>

                <div class="mb-4">
                    <a href="index.php?page=placement" class="btn btn-sm btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-arrow-repeat"></i> Chơi game
                    </a>
                </div>
                
                <p class="small px-3 mb-4" style="color: var(--text-muted);">
                    <?= !empty($user['bio']) ? htmlspecialchars($user['bio']) : 'Chưa có giới thiệu bản thân.' ?>
                </p>
                
                <div class="d-flex justify-content-center gap-2">
                    <div class="mini-stat-box">
                        <small class="fw-bold d-block" style="font-size: 0.65rem; color: var(--text-muted);">THAM GIA</small>
                        <span class="fw-bold" style="color: var(--text-main);"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
                    </div>
                    <div class="mini-stat-box">
                        <small class="fw-bold d-block" style="font-size: 0.65rem; color: var(--text-muted);">KINH NGHIỆM</small>
                        <span class="fw-bold text-warning"><?= number_format($currentXP) ?> XP</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8" id="contentCol">
            <div class="rounded-4 shadow-sm p-4 h-100" style="background: var(--bg-card); border: 1px solid var(--card-border);">
                <div class="tab-content">
                    
                    <div class="tab-pane fade show active" id="overview">
                        
                        <div class="level-card shadow-sm" style="position: relative; overflow: hidden;">
                            <div style="position: absolute; top: -20px; right: -20px; font-size: 10rem; opacity: 0.05; transform: rotate(15deg);">
                                <i class="bi bi-trophy-fill"></i>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3" style="position: relative; z-index: 2;">
                                <div>
                                    <h5 class="fw-bold mb-1 text-primary">
                                        <?php if($isMax): ?>
                                            <i class="bi bi-trophy-fill me-2 text-warning"></i>ĐỈNH VINH QUANG
                                        <?php else: ?>
                                            <i class="bi bi-award-fill me-2"></i>Hành trình thăng hạng
                                        <?php endif; ?>
                                    </h5>
                                    <small class="text-muted">Cấp độ hiện tại: <span class="badge bg-light text-dark border"><?= $currentLvl ?></span></small>
                                </div>
                                
                                <?php if(!$isMax): ?>
                                    <span class="badge rounded-pill px-3 py-2 shadow-sm" style="background: var(--theme-purple); color: white;">
                                        Mục tiêu: <?= $nextLevel ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success rounded-pill px-3 py-2 shadow fw-bold">
                                        <i class="bi bi-check-circle-fill me-1"></i> MAX LEVEL
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div style="position: relative; z-index: 2;">
                                <div class="d-flex justify-content-between small fw-bold mb-1 text-muted">
                                    <span><?= number_format($currentXP) ?> XP</span>
                                    <span>
                                        <?= number_format($reqXP) ?> XP 
                                        <?php if($currentLvl === 'C1' && !$isMax): ?> <i class="bi bi-flag-fill text-danger"></i> <?php endif; ?>
                                    </span>
                                </div>
                                
                                <div class="progress mb-4 shadow-sm" style="height: 20px; border-radius: 10px; background-color: #e9ecef;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                         role="progressbar" 
                                         style="width: <?= $percent ?>%; background: <?= $barColor ?>;">
                                         </div>
                                </div>

                                <?php if ($isMax): ?>
                                    <div class="alert alert-success text-center border-0 bg-success bg-opacity-10 mb-0 rounded-4">
                                        <h5 class="fw-bold text-success mb-1">CHÚC MỪNG NHÀ VÔ ĐỊCH!</h5>
                                        <p class="small mb-2 text-muted">Bạn đã hoàn thành xuất sắc lộ trình học tập.</p>
                                        <a href="index.php?page=placement&action=take_test&target=C2" class="btn btn-sm btn-outline-success rounded-pill fw-bold">
                                            <i class="bi bi-controller me-1"></i> Khiêu chiến lại Void Lord
                                        </a>
                                    </div>

                                <?php elseif ($isLocked): ?>
                                    <button class="btn btn-light text-muted w-100 rounded-pill py-2 fw-bold border" disabled style="cursor: not-allowed; background: var(--input-bg);">
                                        <i class="bi bi-lock-fill me-2"></i> Khóa bài thi <?= $nextLevel ?> (Thiếu <?= number_format($reqXP - $currentXP) ?> XP)
                                    </button>
                                    <p class="text-muted small mt-2 text-center mb-0">
                                        <i class="bi bi-lightbulb"></i> Mẹo: Hoàn thành các bài học để tích lũy XP.
                                    </p>

                                <?php else: ?>
                                    <?php if($currentLvl === 'C1'): ?>
                                        <a href="index.php?page=placement&action=check_eligibility" class="btn btn-danger w-100 rounded-pill py-2 fw-bold shadow text-uppercase">
                                            <i class="bi bi-lightning-fill me-2"></i> KHIÊU CHIẾN VOID LORD (C2)
                                        </a>
                                    <?php else: ?>
                                        <a href="index.php?page=placement&action=check_eligibility" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow">
                                            <i class="bi bi-unlock-fill me-2"></i> Mở khóa bài thi <?= $nextLevel ?> ngay!
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <h4 class="fw-bold mb-4" style="color: var(--text-main);">THỐNG KÊ CHI TIẾT</h4>
                        <div class="row g-3">
                            <div class="col-md-6"><div class="stat-card-modern" style="--theme-color:#20bf6b; --theme-bg:rgba(32, 191, 107, 0.1);" onclick="showHistory('vocabulary')"><div class="icon-square"><i class="bi bi-translate"></i></div><div><h2 class="fw-bold mb-0" style="color: var(--text-main);"><?= $summary['vocabulary'] ?></h2><small class="fw-bold" style="color: var(--text-muted);">Từ vựng</small></div></div></div>
                            <div class="col-md-6"><div class="stat-card-modern" style="--theme-color:#eb3b5a; --theme-bg:rgba(235, 59, 90, 0.1);" onclick="showHistory('grammar')"><div class="icon-square"><i class="bi bi-journal-text"></i></div><div><h2 class="fw-bold mb-0" style="color: var(--text-main);"><?= $summary['grammar'] ?></h2><small class="fw-bold" style="color: var(--text-muted);">Ngữ pháp</small></div></div></div>
                            <div class="col-md-6"><div class="stat-card-modern" style="--theme-color:#0984e3; --theme-bg:rgba(9, 132, 227, 0.1);" onclick="showHistory('reading')"><div class="icon-square"><i class="bi bi-book"></i></div><div><h2 class="fw-bold mb-0" style="color: var(--text-main);"><?= $summary['reading'] ?></h2><small class="fw-bold" style="color: var(--text-muted);">Đọc hiểu</small></div></div></div>
                            <div class="col-md-6"><div class="stat-card-modern" style="--theme-color:#fd9644; --theme-bg:rgba(253, 150, 68, 0.1);" onclick="showHistory('listening')"><div class="icon-square"><i class="bi bi-headphones"></i></div><div><h2 class="fw-bold mb-0" style="color: var(--text-main);"><?= $summary['listening'] ?></h2><small class="fw-bold" style="color: var(--text-muted);">Luyện nghe</small></div></div></div>
                            <div class="col-md-6"><div class="stat-card-modern" style="--theme-color:#6f42c1; --theme-bg:rgba(111, 66, 193, 0.1);" onclick="showHistory('writing')"><div class="icon-square"><i class="bi bi-pencil-square"></i></div><div><h2 class="fw-bold mb-0" style="color: var(--text-main);"><?= $summary['writing'] ?></h2><small class="fw-bold" style="color: var(--text-muted);">Luyện viết</small></div></div></div>
                            <div class="col-md-6"><div class="stat-card-modern" style="--theme-color:#0dcaf0; --theme-bg:rgba(13, 202, 240, 0.1);" onclick="showHistory('speaking')"><div class="icon-square"><i class="bi bi-mic"></i></div><div><h2 class="fw-bold mb-0" style="color: var(--text-main);"><?= $summary['speaking'] ?></h2><small class="fw-bold" style="color: var(--text-muted);">Luyện nói</small></div></div></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="settings">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold" style="color: var(--text-main);">CHỈNH SỬA HỒ SƠ</h4>
                            <p style="color: var(--text-muted);">Cập nhật thông tin cá nhân và mục tiêu học tập</p>
                        </div>
                        <form action="index.php?page=update_profile" method="POST" enctype="multipart/form-data">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <div class="text-center mb-5 p-4 rounded-4" style="background: var(--input-bg); border: 1px solid var(--border-color);">
                                        <div class="mb-3 position-relative d-inline-block">
                                            <img id="avatarPreview" src="<?= !empty($user['avatar']) ? htmlspecialchars($user['avatar']) : $systemAvatars[0] ?>" class="preview-box shadow-sm">
                                            <label for="uploadInput" class="position-absolute bottom-0 end-0 rounded-circle shadow p-2" style="cursor: pointer; border: 1px solid var(--border-color); background: var(--bg-card);">
                                                <i class="bi bi-camera-fill text-primary"></i>
                                            </label>
                                        </div>
                                        <div class="small mb-3" id="avatarStatus" style="color: var(--text-muted);">Chọn ảnh từ máy hoặc danh sách bên dưới</div>
                                        <input type="file" id="uploadInput" name="avatar_file" accept="image/*" class="d-none" onchange="handleFileUpload(this)">
                                        <div class="avatar-grid justify-content-center">
                                            <?php foreach ($systemAvatars as $src): ?>
                                                <img src="<?= $src ?>" class="sys-avatar-option" onclick="selectSystemAvatar(this, '<?= $src ?>')">
                                            <?php endforeach; ?>
                                        </div>
                                        <input type="hidden" name="system_avatar" id="systemAvatarInput">
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label fw-bold small" style="color: var(--text-muted);">GIỚI THIỆU (BIO)</label>
                                            <textarea class="form-control border-0 py-3" name="bio" rows="3" placeholder="Viết đôi dòng về bạn..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold small" style="color: var(--text-muted);">MỤC TIÊU (TARGET)</label>
                                            <select class="form-select border-0 py-3" name="target_level">
                                                <option value="A1" <?= ($user['target_level'] ?? '') == 'A1' ? 'selected' : '' ?>>A1 - Mới bắt đầu</option>
                                                <option value="A2" <?= ($user['target_level'] ?? '') == 'A2' ? 'selected' : '' ?>>A2 - Sơ cấp</option>
                                                <option value="B1" <?= ($user['target_level'] ?? '') == 'B1' ? 'selected' : '' ?>>B1 - Trung cấp</option>
                                                <option value="B2" <?= ($user['target_level'] ?? '') == 'B2' ? 'selected' : '' ?>>B2 - Trung cao cấp</option>
                                                <option value="C1" <?= ($user['target_level'] ?? '') == 'C1' ? 'selected' : '' ?>>C1 - Cao cấp</option>
                                                <option value="C2" <?= ($user['target_level'] ?? '') == 'C2' ? 'selected' : '' ?>>C2 - Thành thạo</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold small" style="color: var(--text-muted);">ĐỔI MẬT KHẨU</label>
                                            <input type="password" class="form-control border-0 py-3" name="new_password" placeholder="Nhập mật khẩu mới (nếu muốn đổi)">
                                        </div>
                                    </div>
                                    <div class="text-center mt-5">
                                        <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-sm w-100" style="background: var(--theme-purple); border:none;">
                                            <i class="bi bi-save me-2"></i> Lưu thay đổi
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="historyModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <button type="button" class="btn-close-float" onclick="closeHistoryModal()"><i class="bi bi-x-lg"></i></button>
            <div class="modal-body" id="modalBody"></div>
        </div>
    </div>
</div>

<script>
function toggleLayout(tabName) {
    const profileCol = document.getElementById('profileCol');
    const contentCol = document.getElementById('contentCol');
    if (tabName === 'settings') {
        profileCol.style.display = 'none'; contentCol.classList.remove('col-lg-8'); contentCol.classList.add('col-lg-12');
    } else {
        profileCol.style.display = 'block'; contentCol.classList.remove('col-lg-12'); contentCol.classList.add('col-lg-8');
    }
}

const previewImg = document.getElementById('avatarPreview');
const systemInput = document.getElementById('systemAvatarInput');
const uploadInput = document.getElementById('uploadInput');
const statusText = document.getElementById('avatarStatus');

function selectSystemAvatar(el, src) {
    document.querySelectorAll('.sys-avatar-option').forEach(img => img.classList.remove('selected'));
    el.classList.add('selected'); previewImg.src = src; systemInput.value = src; uploadInput.value = ''; statusText.textContent = "Đã chọn avatar hệ thống";
}

function handleFileUpload(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            document.querySelectorAll('.sys-avatar-option').forEach(img => img.classList.remove('selected'));
            systemInput.value = ''; statusText.textContent = "Đã chọn ảnh từ máy";
        }
        reader.readAsDataURL(input.files[0]);
    }
}

let modalInstance = null;
function showHistory(skill) {
    const body = document.getElementById('modalBody');
    body.innerHTML = `<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>`;
    document.body.classList.add('modal-open-fullscreen'); 
    const modalEl = document.getElementById('historyModal');
    modalInstance = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
    modalInstance.show();

    fetch(`index.php?page=get_history&skill=${skill}`)
        .then(res => res.text())
        .then(html => { 
            let title = '';
            if(skill==='vocabulary') title='Từ vựng đã thuộc'; else if(skill==='grammar') title='Lịch sử Ngữ pháp';
            else if(skill==='reading') title='Lịch sử Đọc hiểu'; else if(skill==='listening') title='Lịch sử Nghe';
            else if(skill==='writing') title='Lịch sử Viết'; else if(skill==='speaking') title='Lịch sử Nói';
            
            let safeHtml = html.replace(/text-dark/g, ''); 

            body.innerHTML = `
                <div class="p-4 pb-2 border-bottom mb-2" style="border-color: var(--border-color)!important;">
                    <h4 class="fw-bold m-0" style="color: var(--text-main);">${title}</h4>
                </div>
                <div class="px-2 pb-4" style="min-height: 200px;">${safeHtml}</div>
            `; 
        })
        .catch(err => { body.innerHTML = '<p class="text-danger text-center p-4">Lỗi kết nối.</p>'; });
}
function closeHistoryModal() { 
    if (modalInstance) modalInstance.hide(); 
    document.body.classList.remove('modal-open-fullscreen'); 
}
</script>
</body>
</html>