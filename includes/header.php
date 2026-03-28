<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$isLoggedIn = isset($_SESSION['user_id']);
$userAvatar = isset($_SESSION['avatar']) && !empty($_SESSION['avatar']) ? $_SESSION['avatar'] : 'https://cdn-icons-png.flaticon.com/512/4712/4712027.png';
$currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';

// [SỬA ĐỔI] Lấy 'current_level' (Kết quả Test) thay vì 'user_level' chung chung
// Nếu chưa test (NULL hoặc rỗng) thì biến này sẽ là null -> Không hiện badge
$displayLevel = isset($_SESSION['current_level']) && !empty($_SESSION['current_level']) ? $_SESSION['current_level'] : null;
?>
<!DOCTYPE html>
<html lang="vi" data-theme="light"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EngVerse - Luyện thi IELTS AI</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* --- 1. BIẾN MÀU SẮC --- */
        :root {
            --primary-color: #6a62d2;
            --secondary-color: #ff6b6b;
            --bg-body: #f8f9fc;
            --bg-card: #ffffff;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --border-color: #eee;
            --nav-bg: rgba(255, 255, 255, 0.95);
            --shadow-color: rgba(0, 0, 0, 0.05);
            --dropdown-bg: #ffffff;
            --dropdown-hover: #f8f9fa;
        }

        [data-theme="dark"] {
            --primary-color: #8c85ff;
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --nav-bg: rgba(15, 23, 42, 0.95);
            --shadow-color: rgba(0, 0, 0, 0.3);
            --dropdown-bg: #1e293b;
            --dropdown-hover: #334155;
        }

        body { 
            font-family: 'Be Vietnam Pro', sans-serif; 
            background-color: var(--bg-body); 
            color: var(--text-main);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* --- NAVBAR --- */
        .navbar-custom {
            background: var(--nav-bg);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 30px var(--shadow-color);
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
            position: fixed !important;
            top: 0; left: 0; width: 100%;
            z-index: 99999 !important; 
        }

        .brand-text {
            font-weight: 800; font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-left: 8px;
        }

        .nav-link {
            font-weight: 600; color: var(--text-muted) !important;
            margin: 0 5px; border-radius: 8px; padding: 8px 16px !important; transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
            background: rgba(106, 98, 210, 0.1);
        }

        /* Dropdown & Cards */
        .dropdown-menu-custom {
            background-color: var(--dropdown-bg) !important;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 40px var(--shadow-color);
        }
        .dropdown-item { color: var(--text-main); }
        .dropdown-item:hover { background-color: var(--dropdown-hover); color: var(--primary-color); }
        .dropdown-header { color: var(--text-muted); }

        /* Buttons */
        .btn-auth-login { color: var(--primary-color); font-weight: 700; border: 2px solid transparent; padding: 8px 20px; border-radius: 50px; text-decoration: none; }
        .btn-auth-login:hover { background: rgba(106, 98, 210, 0.1); }
        .btn-auth-register { background: var(--primary-color); color: white; font-weight: 700; padding: 8px 24px; border-radius: 50px; border: none; box-shadow: 0 4px 15px rgba(106, 98, 210, 0.3); text-decoration: none; }

        /* --- NÚT DARK MODE --- */
        .theme-toggle-btn {
            width: 40px; height: 40px; border-radius: 50%; border: 1px solid var(--border-color);
            background: var(--bg-card); color: var(--text-main);
            display: flex; align-items: center; justify-content: center; 
            cursor: pointer; transition: 0.3s;
            position: relative; z-index: 100000; pointer-events: auto !important;
        }
        .theme-toggle-btn:hover { background: var(--dropdown-hover); color: var(--primary-color); transform: scale(1.1); }

        .user-profile-toggle {
            display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 5px 12px 5px 5px; border-radius: 50px; 
            border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-main); transition: 0.3s;
        }
        .user-profile-toggle:hover { border-color: var(--primary-color); }
        .user-avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; }
        
        @media (min-width: 992px) { .dropdown:hover > .dropdown-menu { display: block; margin-top: 0; } }
    </style>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php?page=home">
            <i class="bi bi-moon-stars-fill fs-4 text-primary"></i>
            <span class="brand-text">EngVerse</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <i class="bi bi-list fs-2" style="color: var(--text-main);"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item"><a class="nav-link <?php echo ($currentPage=='home')?'active':''; ?>" href="index.php?page=home">Trang chủ</a></li>
                
                <?php if ($isLoggedIn): ?>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-primary <?php echo ($currentPage=='placement')?'active':''; ?>" href="index.php?page=placement">
                        <i class="bi bi-stars"></i> English Level Game
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array($currentPage, ['listening','speaking','reading','writing','vocabulary','grammar'])?'active':''; ?>" href="#" role="button" data-bs-toggle="dropdown">Luyện thi</a>
                    <ul class="dropdown-menu dropdown-menu-custom">
                        <li><a class="dropdown-item" href="index.php?page=listening"><i class="bi bi-headphones text-primary me-2"></i>Listening (Nghe)</a></li>
                        <li><a class="dropdown-item" href="index.php?page=speaking"><i class="bi bi-mic text-info me-2"></i>Speaking (Nói)</a></li>
                        <li><a class="dropdown-item" href="index.php?page=reading"><i class="bi bi-book text-warning me-2"></i>Reading (Đọc)</a></li>
                        <li><a class="dropdown-item" href="index.php?page=writing"><i class="bi bi-pencil-square text-danger me-2"></i>Writing (Viết)</a></li>
                        <li><hr class="dropdown-divider" style="border-color: var(--border-color);"></li>
                        <li><a class="dropdown-item" href="index.php?page=vocabulary"><i class="bi bi-translate text-success me-2"></i>Vocabulary (Từ vựng)</a></li>
                        <li><a class="dropdown-item" href="index.php?page=grammar"><i class="bi bi-journal-text text-secondary me-2"></i>Grammar (Ngữ pháp)</a></li>
                    </ul>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                
                <button class="theme-toggle-btn" onclick="toggleTheme()" title="Chế độ tối/sáng">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                </button>

                <?php if ($isLoggedIn): ?>
                    <div class="dropdown">
                        <div class="user-profile-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= htmlspecialchars($userAvatar) ?>" class="user-avatar" alt="Avatar">
                            <div class="d-none d-md-flex flex-column align-items-start lh-1 ms-1">
                                <span class="fw-bold small"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Học viên'); ?></span>
                                
                                <?php if($displayLevel): ?>
                                    <span class="badge bg-primary rounded-pill mt-1" style="font-size: 0.6rem; padding: 2px 6px;">
                                        <?= htmlspecialchars($displayLevel) ?>
                                    </span>
                                <?php endif; ?>
                                
                            </div>
                            <i class="bi bi-chevron-down small text-muted ms-2"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                            <li><h6 class="dropdown-header text-uppercase small">Tài khoản</h6></li>
                            <li><a class="dropdown-item" href="index.php?page=dashboard"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <li><hr class="dropdown-divider" style="border-color: var(--border-color);"></li>
                                <li><a class="dropdown-item" href="index.php?page=admin_dashboard"><i class="bi bi-gear me-2"></i>Quản trị</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider" style="border-color: var(--border-color);"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?page=logout"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn btn-auth-login">Đăng nhập</a>
                    <a href="index.php?page=register" class="btn btn-auth-register">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<div style="height: 80px;"></div>

<script>
    function toggleTheme() {
        const htmlEl = document.documentElement;
        const current = htmlEl.getAttribute('data-theme');
        const target = current === 'dark' ? 'light' : 'dark';

        htmlEl.setAttribute('data-theme', target);
        htmlEl.setAttribute('data-bs-theme', target);
        localStorage.setItem('theme', target);
        updateIcon(target);
    }

    function updateIcon(theme) {
        const themeIcon = document.getElementById('themeIcon');
        if (!themeIcon) return;
        
        if (theme === 'dark') {
            themeIcon.classList.remove('bi-moon-stars-fill');
            themeIcon.classList.add('bi-sun-fill');
        } else {
            themeIcon.classList.remove('bi-sun-fill');
            themeIcon.classList.add('bi-moon-stars-fill');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const currentTheme = localStorage.getItem('theme') || 'light';
        updateIcon(currentTheme);
    });
</script>
</body>
</html>