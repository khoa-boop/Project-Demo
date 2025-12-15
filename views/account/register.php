<?php
$msg = $_SESSION['flash_msg'] ?? null;
unset($_SESSION['flash_msg']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - EngVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root { --input-height: 40px; }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #11998e, #38ef7d);
            height: 100vh;
            margin: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toast-container-custom { position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; }
        .toast-custom { background: rgba(255,255,255,0.98); border-left: 4px solid; border-radius: 6px; padding: 12px 15px; min-width: 280px; box-shadow: 0 5px 20px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: space-between; animation: slideInRight 0.4s ease forwards; font-size: 0.9rem; }
        .toast-danger { border-left-color: #dc3545; color: #842029; }
        .toast-success { border-left-color: #198754; color: #0f5132; }
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOutRight { to { transform: translateX(100%); opacity: 0; } }

        .bg-icon { position: absolute; color: rgba(255, 255, 255, 0.15); z-index: -1; animation: float 7s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        .icon-1 { top: 5%; right: 5%; font-size: 3rem; } .icon-2 { bottom: 10%; left: 5%; font-size: 3.5rem; } .icon-3 { top: 40%; left: 15%; font-size: 2rem; }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            width: 100%; max-width: 500px;
            padding: 20px 35px; /* Giảm padding một chút để vừa thêm nút Google */
            position: relative;
            max-height: 98vh; overflow-y: auto;
        }
        .glass-card::-webkit-scrollbar { width: 0; }

        .header-compact { text-align: center; margin-bottom: 10px; }
        .header-compact i { font-size: 2rem; color: #198754; margin-bottom: 0px; display: inline-block; }
        .header-compact h3 { font-family: 'Outfit', sans-serif; font-weight: 700; color: #198754; font-size: 1.4rem; margin: 0; }
        .header-compact p { font-size: 0.85rem; color: #6c757d; margin: 0; }

        .form-group { margin-bottom: 10px; position: relative; }
        .form-label { font-size: 0.8rem; font-weight: 600; color: #6c757d; margin-bottom: 2px; display: block; margin-left: 2px; }
        
        .form-control { height: var(--input-height); border-radius: 8px; border: 1px solid #ced4da; padding-left: 35px; font-size: 0.9rem; background: #f8f9fa; }
        .form-control:focus { border-color: #198754; background: #fff; box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.1); }
        .input-icon { position: absolute; left: 12px; bottom: 10px; color: #adb5bd; font-size: 1rem; }
        .toggle-pass { position: absolute; right: 12px; bottom: 10px; cursor: pointer; color: #adb5bd; font-size: 1rem; }

        .strength-container { display: flex; align-items: center; justify-content: space-between; margin-top: 5px; margin-bottom: 5px; }
        .progress { height: 4px; border-radius: 2px; flex-grow: 1; background: #e9ecef; margin-right: 10px; }
        .strength-text { font-size: 0.75rem; font-weight: 700; color: #adb5bd; width: 60px; text-align: right; }

        .password-requirements { list-style: none; padding: 0; margin: 0 0 10px 0; display: flex; flex-wrap: wrap; gap: 8px 15px; }
        .req-item { font-size: 0.75rem; color: #adb5bd; display: flex; align-items: center; transition: 0.3s; }
        .req-item i { font-size: 8px; margin-right: 5px; }
        .req-item.valid { color: #198754; font-weight: 600; }
        .req-item.valid i { content: "\F26A"; font-size: 10px; }

        .btn-register { background: linear-gradient(90deg, #198754, #20c997); color: white; border: none; height: var(--input-height); border-radius: 50px; font-weight: 600; width: 100%; font-size: 0.95rem; margin-bottom: 5px; transition: 0.2s; }
        .btn-register:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(25, 135, 84, 0.3); }
        .btn-register:disabled { background: #adb5bd; transform: none; box-shadow: none; cursor: not-allowed; }

        .login-link { text-align: center; font-size: 0.85rem; color: #6c757d; }
        .divider { display: flex; align-items: center; margin: 10px 0; font-size: 0.75rem; color: #94a3b8; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #e2e8f0; }
        .divider span { padding: 0 10px; }
        .google-btn { width: 100%; display: flex; justify-content: center; margin-bottom: 10px; }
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

<i class="bi bi-rocket-takeoff-fill bg-icon icon-1"></i>
<i class="bi bi-lightbulb-fill bg-icon icon-2"></i>
<i class="bi bi-stars bg-icon icon-3"></i>

<div class="glass-card animate__animated animate__fadeInUp">
    
    <div class="header-compact">
        <i class="bi bi-person-plus-fill animate__animated animate__tada"></i>
        <h3>Join EngVerse</h3>
        <p>Tạo tài khoản miễn phí</p>
    </div>

    <form action="index.php?page=register" method="POST" id="regForm">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">

        <div class="form-group">
            <label class="form-label">Tên đăng nhập</label>
            <i class="bi bi-person input-icon"></i>
            <input type="text" class="form-control" name="username" placeholder="Username" required>
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" class="form-control" name="email" placeholder="email@example.com" required>
        </div>

        <div class="form-group">
            <label class="form-label">Mật khẩu</label>
            <i class="bi bi-lock input-icon"></i>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
            <i class="bi bi-eye-slash toggle-pass" id="togglePass1"></i>
        </div>

        <div class="strength-container">
            <div class="progress"><div class="progress-bar transition-all" id="passStrengthBar" style="width: 0%"></div></div>
            <span class="strength-text" id="strengthText">Trống</span>
        </div>

        <ul class="password-requirements">
            <li class="req-item" id="req-upper"><i class="bi bi-circle-fill"></i> Hoa</li>
            <li class="req-item" id="req-lower"><i class="bi bi-circle-fill"></i> Thường</li>
            <li class="req-item" id="req-number"><i class="bi bi-circle-fill"></i> Số</li>
            <li class="req-item" id="req-special"><i class="bi bi-circle-fill"></i> Ký tự đặc biệt</li>
        </ul>

        <div class="form-group">
            <label class="form-label">Xác nhận mật khẩu</label>
            <i class="bi bi-check2-circle input-icon"></i>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
            <i class="bi bi-eye-slash toggle-pass" id="togglePass2"></i>
        </div>

        <button type="submit" id="btnSubmit" class="btn-register" disabled>
            Đăng Ký Ngay
        </button>

        <div class="divider"><span>HOẶC</span></div>

        <div class="google-btn">
             <div id="g_id_onload" 
                  data-client_id="807947732050-k6ueiskqu6nnu2sdmlg081b9j48i8j7c.apps.googleusercontent.com" 
                  data-callback="handleCredentialResponse" 
                  data-auto_prompt="false">
             </div>
             <div class="g_id_signin" data-type="standard" data-size="large" data-theme="outline" data-text="signup_with" data-shape="pill" data-logo_alignment="left"></div>
        </div>

        <div class="login-link">
            Đã có tài khoản? <a href="index.php?page=login" class="fw-bold text-success text-decoration-none">Đăng nhập</a>
        </div>
    </form>
</div>

<script src="https://accounts.google.com/gsi/client" async defer></script>
<script>
    const passInput = document.getElementById('password');
    const strengthBar = document.getElementById('passStrengthBar');
    const strengthText = document.getElementById('strengthText');
    const btnSubmit = document.getElementById('btnSubmit');
    const confirmPass = document.getElementById('confirm_password');
    const toastContainer = document.getElementById('toastContainer');

    const toggle = (inp, icon) => {
        inp.type = inp.type==='password'?'text':'password';
        icon.classList.toggle('bi-eye'); icon.classList.toggle('bi-eye-slash');
    };
    document.getElementById('togglePass1').onclick = () => toggle(passInput, document.getElementById('togglePass1'));
    document.getElementById('togglePass2').onclick = () => toggle(confirmPass, document.getElementById('togglePass2'));

    const reqs = {
        upper: document.getElementById('req-upper'),
        lower: document.getElementById('req-lower'),
        number: document.getElementById('req-number'),
        special: document.getElementById('req-special')
    };

    passInput.addEventListener('input', function() {
        const val = this.value;
        let score = 0;
        
        if(val.length >= 8) score++;
        if(/[A-Z]/.test(val)) { reqs.upper.classList.add('valid'); score++; } else reqs.upper.classList.remove('valid');
        if(/[a-z]/.test(val)) { reqs.lower.classList.add('valid'); score++; } else reqs.lower.classList.remove('valid');
        if(/[0-9]/.test(val)) { reqs.number.classList.add('valid'); score++; } else reqs.number.classList.remove('valid');
        if(/[^A-Za-z0-9]/.test(val)) { reqs.special.classList.add('valid'); score++; } else reqs.special.classList.remove('valid');

        strengthBar.style.width = (score/5)*100 + '%';
        strengthBar.className = 'progress-bar transition-all';
        strengthText.className = 'strength-text';

        if(score <= 2) { strengthBar.classList.add('bg-danger'); strengthText.innerText="Yếu"; strengthText.style.color="#dc3545"; btnSubmit.disabled=true; }
        else if(score <= 4) { strengthBar.classList.add('bg-warning'); strengthText.innerText="Khá"; strengthText.style.color="#ffc107"; btnSubmit.disabled=true; }
        else { strengthBar.classList.add('bg-success'); strengthText.innerText="Mạnh"; strengthText.style.color="#198754"; btnSubmit.disabled=false; }
        
        if(val.length===0) { strengthText.innerText="Trống"; btnSubmit.disabled=true; }
    });

    function showToast(msg, type='danger') {
        const t = document.createElement('div');
        t.className = `toast-custom toast-${type}`;
        t.innerHTML = `<span><i class="bi bi-exclamation-triangle-fill me-2"></i> ${msg}</span><button type="button" class="btn-close ms-2" onclick="this.parentElement.remove()"></button>`;
        toastContainer.appendChild(t);
        setTimeout(() => { t.style.animation='fadeOutRight 0.5s forwards'; setTimeout(()=>t.remove(),500); }, 3000);
    }

    document.getElementById('regForm').onsubmit = function(e) {
        if(passInput.value !== confirmPass.value) {
            e.preventDefault();
            showToast('Mật khẩu nhập lại không khớp!');
        }
    };

    function handleCredentialResponse(response) {
         fetch('api/google_login.php', {
            method: 'POST', headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ credential: response.credential })
        }).then(res => res.json()).then(data => {
            if (data.success) {
                window.location.href = 'index.php?page=home';
            } else {
                showToast(data.message || 'Đăng ký Google thất bại', 'danger');
            }
        });
    }

    setTimeout(() => { 
        const t = document.querySelector('.toast-custom'); 
        if(t) { t.style.animation='fadeOutRight 0.5s forwards'; setTimeout(()=>t.remove(),500); }
    }, 3000);
</script>
</body>
</html>