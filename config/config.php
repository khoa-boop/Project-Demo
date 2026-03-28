<?php
// 1. CẤU HÌNH CƠ BẢN
define('BASE_URL', 'webtienganh');
define('GROQ_API_KEY', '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');

// 2. CẤU HÌNH ĐIỂM THƯỞNG (XP REWARDS)
define('XP_REWARDS', [
    'VOCAB_LEARNED' => 2,    
    'GRAMMAR_DONE'  => 20,   
    'LISTENING_PASS'=> 30,   
    'READING_PASS'  => 30,   
    'WRITING_DONE'  => 50,   
    'SPEAKING_DONE' => 50    
]);

// 3. BẢN ĐỒ CẤP ĐỘ & BOSS (LEVEL_MAP)
// Logic: xp_required là số điểm cần có để ĐẠT ĐƯỢC cấp độ đó
define('LEVEL_MAP', [
    'A1' => [
        'xp_required' => 0,     
        'name' => 'Khởi động (Beginner)',   
        'boss' => null // A1 là mặc định, không cần Boss
    ],
    'A2' => [
        'xp_required' => 500,   
        'name' => 'Sơ cấp (Elementary)', 
        'boss' => 'Yêu Tinh (Goblin)'
    ],
    'B1' => [
        'xp_required' => 1500,  
        'name' => 'Trung cấp (Intermediate)',    
        'boss' => 'Quái Vật Nhầy (Slime)'
    ],
    'B2' => [
        'xp_required' => 3000,  
        'name' => 'Trung cao cấp (Upper-Int)',     
        'boss' => 'Quái Vật Xúc Tu (Monster)'
    ],
    'C1' => [
        'xp_required' => 5000,  
        'name' => 'Cao cấp (Advanced)',  
        'boss' => 'Hỏa Long (Dragon)'
    ],
    'C2' => [
        'xp_required' => 8000,  
        'name' => 'Thành thạo (Proficiency)',  
        'boss' => 'Chúa Tể Hư Không (Void Lord)'
    ],
]);

// 4. MẢNG PHỤ TRỢ (Dùng cho logic tính toán nhanh)
define('LEVEL_REQUIREMENTS', [
    'A1' => 0,
    'A2' => 500,
    'B1' => 1500,
    'B2' => 3000,
    'C1' => 5000,
    'C2' => 8000
]);
?>