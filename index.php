<?php
// 1. KHỞI TẠO HỆ THỐNG
ob_start(); // BẮT BUỘC: Bật bộ đệm đầu ra để kiểm soát output (tránh lỗi JSON/Header)
session_start();
define('BASE_PATH', __DIR__);

// 2. CONFIG & DATABASE
require_once 'config/config.php';
require_once 'config/database.php';

// 3. HELPERS
require_once 'helpers/Auth.php';

// 4. IMPORT CONTROLLERS
require_once 'controllers/AccountController.php';
require_once 'controllers/VocabularyController.php';
require_once 'controllers/GrammarController.php';
require_once 'controllers/ListeningController.php';
require_once 'controllers/ReadingController.php';
require_once 'controllers/SpeakingController.php';
require_once 'controllers/WritingController.php'; // Đảm bảo file này tồn tại
require_once 'controllers/PlacementController.php';
// require_once 'controllers/BatchGrammarController.php'; // Bỏ comment nếu dùng

// 5. KẾT NỐI DB & KHỞI TẠO CONTROLLERS
try {
    $db = new Database();
    $pdo = $db->getConnection();
} catch (Exception $e) {
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}

$accountController = new AccountController($pdo);
$vocabController = new VocabularyController($pdo);
$grammarController = new GrammarController($pdo);
$listeningController = new ListeningController($pdo);
$readingController = new ReadingController($pdo);
$speakingController = new SpeakingController($pdo);
$writingController = new WritingController($pdo);
$placementController = new PlacementController($pdo);

// 6. LẤY THÔNG TIN PAGE & ACTION
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// =================================================================
// 7. CẤU HÌNH HIỂN THỊ (HEADER & FOOTER)
// =================================================================
$showHeader = true;
$showFooter = true;

// A. Ẩn khi là trang Auth (Login/Register)
if (in_array($page, ['login', 'register', 'logout'])) {
    $showHeader = false;
    $showFooter = false;
}

// B. Ẩn khi đang làm bài (Focus Mode)
if (
    ($page === 'writing' && ($action === 'practice' || $action === 'practice_custom')) || 
    ($page === 'speaking' && $action === 'practice') || 
    ($page === 'listening' && isset($_GET['topic'])) || 
    ($page === 'reading' && isset($_GET['id'])) || 
    ($page === 'vocabulary' && isset($_GET['category'])) ||
    ($page === 'placement') // Trang test đầu vào cũng cần ẩn
) {
    $showHeader = false;
    $showFooter = false;
}

// C. QUAN TRỌNG: Ẩn TUYỆT ĐỐI cho AJAX Request (Trả về JSON)
// Nếu không ẩn, HTML của Header sẽ dính vào JSON gây lỗi cú pháp bên JS
if (
    ($page === 'writing_submit') ||                 // Route xử lý submit Writing
    ($page === 'writing' && $action === 'submit') || // Fallback route cũ
    ($page === 'speaking' && $action === 'analyze') ||
    ($page === 'vocabulary' && $action === 'mark_word')
) {
    $showHeader = false;
    $showFooter = false;
}

// =================================================================
// 8. HIỂN THỊ GIAO DIỆN
// =================================================================

// Render Header
if ($showHeader) {
    include 'includes/header.php';
}

// Kiểm tra đăng nhập (Middleware đơn giản)
$authPages = ['vocabulary', 'grammar', 'listening', 'reading', 'speaking', 'writing', 'dashboard', 'update_profile', 'placement'];
if (!isset($_SESSION['user_id']) && in_array($page, $authPages)) {
    $_SESSION['flash_msg'] = ['type' => 'warning', 'text' => 'Vui lòng đăng nhập để tiếp tục!'];
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    header("Location: index.php?page=login");
    exit;
}

// Routing (Điều hướng)
switch ($page) {
    // --- ACCOUNT ---
    case 'login': $accountController->login(); break;
    case 'register': $accountController->register(); break;
    case 'logout': $accountController->logout(); break;
    case 'dashboard': $accountController->dashboard(); break;
    case 'update_profile': $accountController->update_profile(); break;
    case 'get_history': $accountController->get_history(); break;

    // --- VOCABULARY ---
    case 'vocabulary': 
        // Xử lý Admin Actions bên trong Controller hoặc tách ra
        if (in_array($action, ['add', 'edit', 'delete'])) {
            // Check Admin role if needed
        }
        $vocabController->index(); 
        break;
    
    // --- GRAMMAR ---
    case 'grammar':
        if ($action === 'detail' && isset($_GET['id'])) $grammarController->showLesson($_GET['id']);
        else $grammarController->index();
        break;
        
    // --- LISTENING ---
    case 'listening':
        if (isset($_GET['level']) && isset($_GET['topic'])) $listeningController->practice();
        elseif (isset($_GET['level'])) $listeningController->showLevel();
        else $listeningController->index();
        break;

    // --- READING ---
    case 'reading':
        if (isset($_GET['id'])) $readingController->test();
        elseif (isset($_GET['level'])) $readingController->index();
        else $readingController->levels();
        break;
        
    // --- SPEAKING ---
    case 'speaking':
        if ($action === 'analyze') $speakingController->analyze();
        elseif ($action === 'practice') $speakingController->practice();
        else $speakingController->index();
        break;

    // --- WRITING (Cập nhật chuẩn) ---
    case 'writing':
        if ($action === 'create_custom') {
            $writingController->create_custom();
        } elseif ($action === 'practice_custom') {
            $writingController->practice_custom();
        } elseif ($action === 'practice' || isset($_GET['id'])) {
            $writingController->practice();
        } elseif ($action === 'submit') {
            $writingController->submit(); // Handle AJAX submit via ?page=writing&action=submit
        } else {
            $writingController->index();
        }
        break;

    // Route riêng cho AJAX Submit (để chắc chắn không bị nhầm lẫn)
    case 'writing_submit':
        $writingController->submit(); 
        break;

    // --- PLACEMENT TEST ---
    case 'placement':
    require_once 'controllers/PlacementController.php';
    $controller = new PlacementController($pdo);
    
    $action = $_GET['action'] ?? 'index';
    
    if ($action === 'take_test') {
        $controller->take_test();
    } elseif ($action === 'win_boss') { // Thêm dòng này để xử lý Ajax thắng
        $controller->win_boss();
    } else {
        $controller->index();
    }
    break;

    case 'save_result': // Thêm case này
    require_once 'controllers/AccountController.php';
    $accountCtl = new AccountController($pdo);
    $accountCtl->save_result();
    break;
    // --- HOME ---
    case 'home':
    default:
        include 'views/home.php';
        break;
}

// Render Footer
if ($showFooter) {
    include 'includes/footer.php';
}

// Đẩy bộ đệm ra trình duyệt (Kết thúc)
ob_end_flush();
?>