<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Journey Map - EngVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        /* GIỮ NGUYÊN CSS */
        :root { 
            --bg-map: #2c3e50; 
            --path-color: #34495e; 
            --node-locked: #34495e; 
            --node-active: #f1c40f; 
            --node-done: #2ecc71; 
            --text-light: #ecf0f1;
            --final-color: #9b59b6; 
        }
        
        body { background-color: var(--bg-map); font-family: 'Outfit', sans-serif; color: var(--text-light); min-height: 100vh; overflow-x: hidden; position: relative; }
        .bg-pattern { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; pointer-events: none; overflow: hidden; }
        .bg-icon { position: absolute; color: rgba(255, 255, 255, 0.05); font-size: 4rem; animation: float 6s ease-in-out infinite; }
        .bg-icon:nth-child(1) { top: 10%; left: 5%; animation-delay: 0s; }
        .bg-icon:nth-child(2) { top: 20%; right: 10%; animation-delay: 1s; }
        
        @keyframes float { 0% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(5deg); } 100% { transform: translateY(0px) rotate(0deg); } }

        .map-wrapper { position: relative; z-index: 1; padding: 80px 20px 150px; max-width: 700px; margin: 0 auto; }
        .path-line { position: absolute; top: 100px; bottom: 100px; left: 50%; width: 12px; background: var(--path-color); transform: translateX(-50%); border-radius: 10px; z-index: 0; box-shadow: inset 0 0 10px rgba(0,0,0,0.5); }

        .level-row { display: flex; justify-content: center; margin-bottom: 100px; position: relative; }
        .level-row:nth-child(odd) { transform: translateX(-120px); }
        .level-row:nth-child(even) { transform: translateX(120px); }
        
        .node-container { width: 280px; position: relative; z-index: 2; }
        
        .node-card {
            background: var(--node-locked); border-radius: 20px; padding: 20px;
            border: 4px solid rgba(255,255,255,0.1); text-align: center; transition: all 0.3s;
            position: relative; box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }
        
        .level-badge {
            width: 70px; height: 70px; margin: -55px auto 15px;
            background: #2c3e50; border: 5px solid; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; font-weight: 800; color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2); z-index: 3; position: relative;
        }

        .level-row.done .node-card { background: var(--node-done); border-color: #27ae60; }
        .level-row.done .level-badge { border-color: var(--node-done); color: var(--node-done); background: white; }
        
        .level-row.active .node-card { 
            background: white; color: #333; transform: scale(1.15); 
            border-color: var(--node-active); box-shadow: 0 0 40px rgba(241, 196, 15, 0.4);
        }
        .level-row.active .level-badge { 
            border-color: var(--node-active); color: #fff; background: var(--node-active);
            animation: pulse-border 2s infinite;
        }

        .level-row.active.final-boss-node .node-card {
            border-color: var(--final-color);
            box-shadow: 0 0 50px rgba(155, 89, 182, 0.6);
        }
        .level-row.active.final-boss-node .level-badge {
            background: var(--final-color);
            border-color: var(--final-color);
            animation: pulse-final 2s infinite;
        }
        @keyframes pulse-final { 0% { box-shadow: 0 0 0 0 rgba(155, 89, 182, 0.7); } 70% { box-shadow: 0 0 0 20px rgba(155, 89, 182, 0); } 100% { box-shadow: 0 0 0 0 rgba(155, 89, 182, 0); } }

        /* Animation nhấp nháy cho text mở khóa */
        @keyframes blink-yellow { 0% { opacity: 0.7; } 50% { opacity: 1; text-shadow: 0 0 10px #f1c40f; } 100% { opacity: 0.7; } }
        .text-unlocked { animation: blink-yellow 1.5s infinite; color: #f1c40f !important; }

        .xp-progress { height: 8px; background: #e0e0e0; border-radius: 4px; margin: 10px 0; overflow: hidden; }
        .xp-fill { height: 100%; background: #f39c12; width: 0%; transition: 1s; }
        .final-boss-node .xp-fill { background: var(--final-color); }

        .hud { position: fixed; top: 20px; left: 20px; z-index: 100; background: rgba(0,0,0,0.6); backdrop-filter: blur(8px); padding: 10px 20px; border-radius: 50px; border: 1px solid rgba(255,255,255,0.2); display: flex; align-items: center; gap: 15px; color: white; }
        .btn-close-map, .btn-guide { position: fixed; top: 20px; z-index: 100; width: 45px; height: 45px; border-radius: 50%; border: none; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; transition: 0.2s; text-decoration: none; }
        .btn-close-map { right: 20px; background: rgba(231, 76, 60, 0.9); color: white; }
        .btn-guide { right: 75px; background: rgba(52, 152, 219, 0.9); color: white; }

        .modal-content { background: #2c3e50; color: #ecf0f1; border: 2px solid rgba(255,255,255,0.2); border-radius: 20px; }
        .table-dark-custom { --bs-table-bg: transparent; --bs-table-color: #ecf0f1; border-color: rgba(255,255,255,0.1); }
        
        /* CSS cho List XP trong Modal */
        .xp-list li { margin-bottom: 12px; display: flex; align-items: center; font-size: 0.95rem; }
        .xp-badge { width: 80px; text-align: center; display: inline-block; margin-right: 12px; padding: 4px 0; border-radius: 6px; font-weight: bold; font-size: 0.85rem; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<div class="bg-pattern">
    <i class="bi bi-alphabet bg-icon"></i>
    <i class="bi bi-controller bg-icon" style="top:50%; left:50%"></i>
</div>

<div class="hud shadow-lg">
    <img src="<?php echo $user['avatar'] ?? 'assets/images/default.png'; ?>" class="rounded-circle border border-2 border-warning" width="40" height="40">
    <div class="d-flex flex-column">
        <span class="fw-bold" style="font-size: 0.9rem;"><?php echo htmlspecialchars($user['username']); ?></span>
        <small class="text-warning"><i class="bi bi-lightning-fill"></i> <?php echo number_format($currentXP); ?> XP</small>
    </div>
</div>

<button class="btn-guide shadow-lg" data-bs-toggle="modal" data-bs-target="#guideModal" title="Hướng dẫn">
    <i class="bi bi-question-lg"></i>
</button>
<a href="index.php?page=dashboard" class="btn-close-map shadow-lg" title="Thoát">
    <i class="bi bi-x-lg"></i>
</a>

<div class="map-wrapper">
    <div class="path-line"></div>
    <div class="text-center mb-5 position-relative z-2">
        <span class="badge bg-success rounded-pill px-4 py-2 fs-6 shadow text-uppercase">
            <i class="bi bi-flag-fill me-2"></i> Khởi đầu
        </span>
    </div>

    <?php 
    $levels = array_keys(LEVEL_MAP); 
    $userLevelIndex = array_search($currentLevel, $levels); 

    foreach ($levels as $index => $code): 
        $data = LEVEL_MAP[$code];
        $status = 'locked';
        
        // --- 1. XÁC ĐỊNH TRẠNG THÁI NODE ---
        if ($index < $userLevelIndex) $status = 'done';
        if ($index == $userLevelIndex) $status = 'active';

        // Fix C1 -> C2
        if ($currentLevel == 'C1') {
            if ($code == 'C1') $status = 'done';   
            if ($code == 'C2') $status = 'active'; 
        }
        // Fix C2 Max
        if ($currentLevel == 'C2' && $code == 'C2') {
            $status = 'active'; 
        }

        // --- 2. TÍNH TOÁN THANH XP VÀ LEVEL BOSS KẾ TIẾP ---
        $reqXP = 0; $progress = 0; $isBossReady = false;
        
        $targetLevelCode = '';
        $bossName = '';

        if ($code === 'A1') {
            // A1: Mặc định là tập luyện A1
            $targetLevelCode = 'A1'; 
            $progress = 100;
            $isBossReady = true; 
        } 
        elseif ($status == 'active') {
            if ($code == 'C2') {
                $targetLevelCode = 'C2';
                $bossName = 'Void Lord';

                if ($currentLevel == 'C2') {
                    $reqXP = LEVEL_MAP['C2']['xp_required']; 
                    $progress = 100;
                } else {
                    $targetXP = LEVEL_MAP['C2']['xp_required']; 
                    $baseXP = LEVEL_MAP['C1']['xp_required'];   
                    $reqXP = $targetXP;
                    $progress = max(0, min(100, (($currentXP - $baseXP) / ($targetXP - $baseXP)) * 100));
                }
            } else {
                $nextLevelCode = $levels[$index + 1] ?? null;
                
                if ($nextLevelCode) {
                    $targetLevelCode = $nextLevelCode; 
                    $bossName = LEVEL_MAP[$nextLevelCode]['boss']; 
                    
                    $reqXP = LEVEL_MAP[$nextLevelCode]['xp_required'];
                    $progress = ($reqXP > 0) ? min(100, ($currentXP / $reqXP) * 100) : 100;
                }
            }
            
            if ($progress >= 100) $isBossReady = true;
        } 
        elseif ($status == 'done') {
            $progress = 100;
            $targetLevelCode = $code; 
        }

        // Class CSS
        $rowClass = $status;
        if ($code == 'C2' && $status == 'active') $rowClass .= ' final-boss-node';
    ?>
    <div class="level-row <?php echo $rowClass; ?>">
        <div class="node-container">
            <div class="level-badge shadow">
                <?php if($status == 'done'): ?> <i class="bi bi-check-lg fs-1"></i>
                <?php else: echo $code; endif; ?>
            </div>
            <div class="node-card">
                <h5 class="fw-bold mb-1 text-uppercase"><?php echo $data['name']; ?></h5>
                
                <?php if ($status == 'active'): ?>
                    
                    <?php if ($code === 'A1'): ?>
                        <div class="alert alert-warning py-2 mb-3 small border-0 bg-opacity-25 bg-warning text-warning fw-bold">
                            <i class="bi bi-unlock-fill"></i> Tự do tập luyện
                        </div>
                        <a href="index.php?page=placement&action=take_test&target=A1" class="btn w-100 rounded-pill fw-bold shadow-sm text-dark btn-warning">
                             <i class="bi bi-controller"></i> LUYỆN TẬP A1
                        </a>
                        <?php elseif ($code == 'C2' && $currentLevel == 'C2'): ?>
                        <div class="text-white small py-2 fw-bold text-uppercase" style="color: #f1c40f !important;">
                            <i class="bi bi-trophy-fill"></i> Nhà vô địch
                        </div>
                        <a href="index.php?page=placement&action=take_test&target=C2" class="btn btn-outline-danger btn-sm w-100 rounded-pill border-opacity-75 mt-2 fw-bold">
                            <i class="bi bi-arrow-repeat"></i> Khiêu chiến lại Void Lord
                        </a>

                    <?php else: ?>
                        <div class="xp-progress"><div class="xp-fill" style="width: <?php echo $progress; ?>%;"></div></div>
                        
                        <div class="d-flex justify-content-between small fw-bold mb-3 text-muted">
                            <span><?php echo number_format($currentXP); ?></span>
                            <span>
                                <?php echo number_format($reqXP); ?> XP
                                <?php if($code == 'C2'): ?> <i class="bi bi-flag-checkered text-danger"></i><?php endif; ?>
                            </span>
                        </div>
                        
                        <?php if (!$isBossReady): ?>
                            <div class="text-center small text-muted fst-italic mt-2">
                                <i class="bi bi-info-circle"></i> Cày đủ XP để mở khóa cấp tiếp theo
                            </div>
                        <?php else: ?>
                             <div class="text-center small text-success fw-bold mt-2 animate-pulse">
                                <i class="bi bi-arrow-down"></i> Cấp độ tiếp theo đã mở!
                            </div>
                        <?php endif; ?>

                    <?php endif; ?>

                <?php elseif ($status == 'done'): ?>
                    <div class="text-white small py-2 fw-bold"><i class="bi bi-star-fill text-warning"></i> Hoàn thành</div>
                    
                    <a href="index.php?page=placement&action=take_test&target=<?php echo $code; ?>" 
                       class="btn btn-outline-light btn-sm w-100 rounded-pill border-opacity-25 text-white-50" style="font-size: 0.8rem;">
                       <i class="bi bi-arrow-repeat"></i> Đấu lại <?php echo $code; ?>
                    </a>

                <?php else: ?>
                    
                    <?php 
                        $requiredXPForThisNode = $data['xp_required'] ?? 999999;
                    ?>

                    <?php if ($currentXP >= $requiredXPForThisNode): ?>
                        <div class="text-unlocked small py-2 fw-bold text-uppercase">
                            <i class="bi bi-unlock-fill"></i> Đủ điều kiện!
                        </div>
                        <a href="index.php?page=placement&action=take_test&target=<?php echo $code; ?>" 
                           class="btn btn-warning btn-sm w-100 rounded-pill fw-bold shadow-sm text-dark border-warning animate-pulse">
                            <i class="bi bi-swords"></i> KHIÊU CHIẾN
                        </a>

                    <?php else: ?>
                        <div class="text-white-50 small py-2"><i class="bi bi-lock-fill"></i> Chưa mở khóa</div>
                        <?php if($code == 'C2'): ?>
                             <small class="d-block text-white-50" style="font-size: 0.75rem;">(Cần: 5,000 XP)</small>
                        <?php else: ?>
                            <small class="d-block text-white-50" style="font-size: 0.75rem;">(Cần: <?php echo number_format($requiredXPForThisNode); ?> XP)</small>
                        <?php endif; ?>
                    <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="text-center mt-5 position-relative z-2">
        <span class="badge bg-danger rounded-pill px-4 py-2 fs-6 shadow"><i class="bi bi-award-fill me-2"></i> HOÀN THÀNH KHÓA HỌC</span>
    </div>
</div>

<div class="modal fade" id="guideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-info"><i class="bi bi-map-fill me-2"></i> BẢN ĐỒ CẤP ĐỘ</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small mb-4" style="color: #bdc3c7;">Hành trình từ con số 0 đến bậc thầy ngôn ngữ.</p>
                
                <h6 class="fw-bold text-warning mb-3">1. Cách kiếm XP (Kinh nghiệm)</h6>
                <ul class="list-unstyled xp-list ps-1">
                    <li><span class="xp-badge bg-secondary text-white">+2 XP</span> <span>Học 1 từ vựng mới</span></li>
                    <li><span class="xp-badge bg-primary text-white">+20 XP</span> <span>Học và làm bài tập ngữ pháp</span></li>
                    <li><span class="xp-badge bg-info text-dark">+30 XP</span> <span>Nghe/Đọc đạt > 50% điểm</span></li>
                    <li><span class="xp-badge bg-warning text-dark">+50 XP</span> <span>Hoàn thành bài viết/nói</span></li>
                </ul>

                <h6 class="fw-bold text-warning mb-2 mt-4">2. Điều kiện mở khóa Boss</h6>
                <div class="table-responsive">
                    <table class="table table-dark-custom table-sm small align-middle">
                        <thead>
                            <tr style="color: #bdc3c7;">
                                <th>Cấp độ</th>
                                <th>Khoảng XP</th>
                                <th>Mục tiêu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><span class="badge bg-primary">A1</span></td><td>Miễn phí</td><td class="text-white">Tập luyện tự do (Tân Binh)</td></tr>
                            <tr><td><span class="badge bg-secondary">A1 <i class="bi bi-arrow-right"></i> A2</span></td><td>0 - 500</td><td class="text-warning">Mở khóa A2 (Boss Goblin)</td></tr>
                            <tr><td><span class="badge bg-secondary">A2 <i class="bi bi-arrow-right"></i> B1</span></td><td>500 - 1,500</td><td class="text-warning">Mở khóa B1 (Boss Slime)</td></tr>
                            <tr><td><span class="badge bg-secondary">B1 <i class="bi bi-arrow-right"></i> B2</span></td><td>1,500 - 3,000</td><td class="text-warning">Mở khóa B2 (Boss Orc)</td></tr>
                            <tr><td><span class="badge bg-secondary">B2 <i class="bi bi-arrow-right"></i> C1</span></td><td>3,000 - 5,000</td><td class="text-warning">Mở khóa C1 (Boss Dragon)</td></tr>
                            <tr style="border-top: 2px dashed #9b59b6; background: rgba(155, 89, 182, 0.1);"><td><span class="badge bg-danger">C1 <i class="bi bi-arrow-right"></i> C2</span></td><td class="fw-bold text-info">5,000 - 8,000</td><td class="fw-bold text-danger">TRÙM CUỐI: Void Lord</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-primary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Đã hiểu!</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ưu tiên tìm nút KHIÊU CHIẾN (vừa mở khóa) để cuộn tới
        let targetNode = document.querySelector('.btn-warning.animate-pulse');
        
        // Nếu không có nút khiêu chiến thì tìm level đang active
        if(!targetNode) {
            targetNode = document.querySelector('.level-row.active');
        } else {
            // Lấy cả dòng level chứa nút đó
            targetNode = targetNode.closest('.level-row');
        }

        if (targetNode) {
            setTimeout(() => {
                targetNode.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }, 300);
        }
    });
</script>

</body>
</html>