<?php
$msg = $_SESSION['flash_msg'] ?? null;
unset($_SESSION['flash_msg']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - EngVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root { --input-height: 42px; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            height: 100vh;
            margin: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toast-container-custom { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .toast-custom { background: rgba(255,255,255,0.95); backdrop-filter: blur(5px); border-left: 4px solid; border-radius: 6px; padding: 12px 15px; min-width: 280px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: space-between; animation: slideInRight 0.4s ease forwards; margin-bottom: 8px; font-size: 0.9rem; }
        .toast-danger { border-left-color: #dc3545; color: #842029; }
        .toast-success { border-left-color: #198754; color: #0f5132; }
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOutRight { to { transform: translateX(100%); opacity: 0; } }

        .bg-icon { position: absolute; color: rgba(255, 255, 255, 0.1); z-index: -1; animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        .icon-1 { top: 10%; left: 10%; font-size: 3rem; } .icon-2 { top: 15%; right: 15%; font-size: 2.5rem; animation-delay: 1s; }
        .icon-3 { bottom: 15%; left: 20%; font-size: 4rem; animation-delay: 2s; } .icon-4 { bottom: 10%; right: 10%; font-size: 3rem; animation-delay: 1.5s; }

        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%; max-width: 420px; padding: 30px;
            max-height: 95vh; overflow-y: auto;
        }
        .glass-card::-webkit-scrollbar { width: 0; }

        .logo-area { margin-bottom: 20px; text-align: center; }
        .logo-icon { font-size: 2.5rem; color: #4e54c8; display: inline-block; margin-bottom: 5px; }
        .welcome-text { font-family: 'Outfit', sans-serif; font-weight: 700; color: #2d3436; margin: 0; font-size: 1.5rem; }
        
        .form-group { margin-bottom: 15px; }
        .form-control { height: var(--input-height); border-radius: 10px; border: 1px solid #e2e8f0; padding-left: 40px; font-size: 0.95rem; }
        .form-control:focus { border-color: #4e54c8; box-shadow: 0 0 0 3px rgba(78, 84, 200, 0.1); }
        .input-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.1rem; }
        .toggle-pass { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94a3b8; }

        .btn-login { background: linear-gradient(90deg, #4e54c8, #8f94fb); color: white; border: none; height: var(--input-height); border-radius: 50px; font-weight: 600; width: 100%; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(78, 84, 200, 0.3); }

        .divider { display: flex; align-items: center; margin: 15px 0; font-size: 0.8rem; color: #94a3b8; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #e2e8f0; }
        .divider span { padding: 0 10px; }
        .google-btn { width: 100%; display: flex; justify-content: center; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="toast-container-custom" id="toastContainer">
    <?php if ($msg): ?>
        <div class="toast-custom toast-<?= $msg['type'] ?>">
            <span><i class="bi bi-info-circle-fill me-2"></i> <?= htmlspecialchars($msg['text']) ?></span>
            <button type="button" class="btn-close ms-2" onclick="this.parentElement.remove()"></button>
        </div>
    <?php endif; ?>
</div>

<i class="bi bi-book-half bg-icon icon-1"></i>
<i class="bi bi-mortarboard-fill bg-icon icon-2"></i>
<i class="bi bi-globe-americas bg-icon icon-3"></i>
<i class="bi bi-chat-dots-fill bg-icon icon-4"></i>

<div class="glass-card animate__animated animate__zoomIn">
    
    <div class="logo-area">
        <i class="bi bi-planet logo-icon animate__animated animate__pulse animate__infinite"></i>
        <h3 class="welcome-text">Welcome Back</h3>
        <p class="text-muted small m-0">Đăng nhập để tiếp tục</p>
    </div>

    <form method="POST" action="index.php?page=login">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">

        <div class="form-group position-relative">
            <i class="bi bi-person input-icon"></i>
            <input type="text" class="form-control" name="identifier" placeholder="Email / Username" required>
        </div>

        <div class="form-group position-relative">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" class="form-control" id="password" name="password" placeholder="Mật khẩu" required>
            <i class="bi bi-eye-slash toggle-pass" id="togglePass"></i>
        </div>

        <button type="submit" class="btn-login">Đăng Nhập</button>

        <div class="divider"><span>HOẶC</span></div>

        <div class="google-btn">
             <div id="g_id_onload" 
                  data-client_id="807947732050-k6ueiskqu6nnu2sdmlg081b9j48i8j7c.apps.googleusercontent.com" 
                  data-callback="handleCredentialResponse" 
                  data-auto_prompt="false">
             </div>
             <div class="g_id_signin" data-type="standard" data-size="large" data-theme="outline" data-text="sign_in_with" data-shape="pill" data-logo_alignment="left" data-width="360"></div>
        </div>

        <div class="text-center">
            <small class="text-muted">Chưa có tài khoản? <a href="index.php?page=register" class="fw-bold text-primary text-decoration-none">Đăng ký</a></small>
        </div>
    </form>
</div>

<script src="https://accounts.google.com/gsi/client" async defer></script>
<script>
    document.getElementById('togglePass').addEventListener('click', function() {
        const input = document.getElementById('password');
        const type = input.type === 'password' ? 'text' : 'password';
        input.type = type;
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });

    function handleCredentialResponse(response) {
         fetch('api/google_login.php', {
            method: 'POST', 
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ credential: response.credential })
        }).then(res => res.json()).then(data => {
            if (data.success) {
                // [MỚI] Chuyển hướng đến link server trả về (Home hoặc Trang bài học cũ)
                window.location.href = data.redirect; 
            } else {
                showToast(data.message || 'Đăng nhập Google thất bại', 'danger');
            }
        });
    }

    function showToast(msg, type) {
        const t = document.createElement('div');
        t.className = `toast-custom toast-${type}`;
        t.innerHTML = `<span><i class="bi bi-info-circle-fill me-2"></i> ${msg}</span><button type="button" class="btn-close ms-2" onclick="this.parentElement.remove()"></button>`;
        document.getElementById('toastContainer').appendChild(t);
        setTimeout(() => { t.style.animation='fadeOutRight 0.5s forwards'; setTimeout(()=>t.remove(),500); }, 3000);
    }
    
    setTimeout(() => { 
        const t = document.querySelector('.toast-custom'); 
        if(t) { t.style.animation='fadeOutRight 0.5s forwards'; setTimeout(()=>t.remove(),500); }
    }, 3000);
</script>
</body>
</html>