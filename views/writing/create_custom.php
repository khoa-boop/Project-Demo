<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Custom Topic - EngVerse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Be+Vietnam+Pro:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- Dark Mode Configuration --- */
        body { 
            background: var(--bg-body); /* Theme aware */
            font-family: 'Be Vietnam Pro', sans-serif; 
            color: var(--text-main);
        }
        .custom-card { 
            max-width: 700px; 
            margin: 50px auto; 
            background: var(--bg-card); /* Theme aware */
            border-radius: 20px; 
            padding: 40px; 
            box-shadow: 0 15px 40px var(--shadow-color);
            border: 1px solid var(--border-color);
        }
        
        /* Tiêu đề */
        .page-title {
            font-family: 'Patrick Hand', cursive; 
            font-size: 3rem; 
            background: linear-gradient(45deg, #f1c40f, #e67e22);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            filter: drop-shadow(2px 2px 0px rgba(241, 196, 15, 0.2));
        }

        /* Form Inputs - Dark Mode */
        .form-control, .form-select {
            background-color: var(--bg-body) !important;
            color: var(--text-main) !important;
            border: 1px solid var(--border-color) !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f39c12 !important;
            box-shadow: 0 0 0 4px rgba(243, 156, 18, 0.1);
        }
        
        .form-label { color: var(--text-muted); }
        .form-text { color: var(--text-muted) !important; }
        
        /* Buttons */
        .btn-cancel {
            background: var(--bg-body); color: var(--text-main); border: 1px solid var(--border-color);
        }
        .btn-cancel:hover { background: var(--border-color); color: var(--text-main); }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>
<div style="height: 40px;"></div>

<div class="container">
    <div class="custom-card">
        <h2 class="text-center fw-bold page-title">
            <i class="bi bi-pencil-fill me-2" style="color: #f39c12;"></i>
            TẠO BÀI LUYỆN TẬP
        </h2>
        
        <form action="index.php?page=writing&action=practice_custom" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Loại bài:</label>
                <select name="type" class="form-select rounded-pill">
                    <option value="IELTS Task 1">IELTS Task 1 (Biểu đồ/Map/Process)</option>
                    <option value="IELTS Task 2">IELTS Task 2 (Essay)</option>
                    <option value="General Writing">Viết thư / Khác</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tiêu đề bài viết:</label>
                <input type="text" name="title" class="form-control rounded-pill" placeholder="VD: Map of recycled paper process..." required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nội dung câu hỏi (Đề bài):</label>
                <textarea name="question" class="form-control" rows="5" placeholder="Copy đề bài vào đây..." required></textarea>
                <div class="form-text fst-italic">AI sẽ dựa vào nội dung này để chấm điểm bài làm của bạn.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Ảnh đề bài (Nếu có):</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <div class="form-text">Hỗ trợ .jpg, .png (Dùng cho Task 1 Map/Chart).</div>
            </div>

            <div class="text-center pt-3">
                <a href="index.php?page=writing" class="btn btn-cancel rounded-pill px-4 me-2">Hủy</a>
                <button type="submit" class="btn text-white fw-bold rounded-pill px-5 shadow-sm" style="background: #ff9f43; border: none;">
                    Bắt đầu viết <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>