<?php 
$msg = $_SESSION['flash_msg'] ?? null;
unset($_SESSION['flash_msg']);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div style="height: 80px;"></div>

<div class="container-fluid px-4 py-4">
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show shadow-sm">
            <?= htmlspecialchars($msg['text']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 bg-white p-3 rounded shadow-sm">
        <h4 class="fw-bold text-dark m-0"><i class="bi bi-book-half me-2"></i>Quản lý Bài Đọc</h4>
        <button class="btn btn-primary fw-bold" onclick="openAddModal()">
            <i class="bi bi-plus-lg"></i> Thêm Mới
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="height: 75vh; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>ID</th>
                            <th>Tiêu đề</th>
                            <th>Cấp độ</th>
                            <th>Số từ</th>
                            <th>Ảnh bìa</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tests as $row): 
                            $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td class="fw-bold text-primary"><?= htmlspecialchars($row['title']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['level']) ?></span></td>
                            <td><?= $row['word_count'] ?></td>
                            <td>
                                <?php if($row['thumbnail']): ?>
                                    <img src="assets/reading_thumbnails/<?= htmlspecialchars($row['thumbnail']) ?>" style="height: 30px; border-radius: 4px;">
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning me-1" onclick='openEditModal(<?= $jsonData ?>)'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="index.php?page=reading&action=delete&id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Xóa bài này?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="readingModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="modalTitle">Thêm Bài Đọc</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4 bg-light">
                <form method="POST" id="readingForm" enctype="multipart/form-data" onsubmit="prepareJSON()">
                    <input type="hidden" name="id" id="readId">
                    <input type="hidden" name="questions_json" id="questionsJson">
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white fw-bold text-primary">I. Nội dung Bài đọc</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="fw-bold small">Tiêu đề</label>
                                    <input type="text" class="form-control" name="title" id="title" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="fw-bold small">Cấp độ</label>
                                    <select class="form-select" name="level" id="level">
                                        <option value="A1">A1 - Beginner</option>
                                        <option value="A2">A2 - Elementary</option>
                                        <option value="B1">B1 - Intermediate</option>
                                        <option value="B2">B2 - Upper Int.</option>
                                        <option value="C1">C1 - Advanced</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="fw-bold small">Nội dung bài đọc (HTML)</label>
                                    <textarea class="form-control font-monospace" name="passage" id="passage" rows="8" placeholder="Paste đoạn văn vào đây..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="fw-bold small">Ảnh bìa</label>
                                    <input type="file" class="form-control" name="thumbnail">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white fw-bold text-success d-flex justify-content-between align-items-center">
                            <span>II. Câu hỏi trắc nghiệm</span>
                            <button type="button" class="btn btn-sm btn-success rounded-pill px-3" onclick="addQuestionBlock()">
                                <i class="bi bi-plus-lg"></i> Thêm câu hỏi lớn
                            </button>
                        </div>
                        <div class="card-body bg-light" id="questionsContainer">
                            </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer bg-white border-top">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" form="readingForm" class="btn btn-primary px-5 fw-bold shadow">
                    <i class="bi bi-save me-2"></i> LƯU LẠI
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    const modalEl = document.getElementById('readingModal');
    const modal = new bootstrap.Modal(modalEl);
    const container = document.getElementById('questionsContainer');

    // --- 1. MỞ MODAL THÊM ---
    function openAddModal() {
        document.getElementById('readingForm').reset();
        document.getElementById('readId').value = '';
        container.innerHTML = ''; 
        document.getElementById('readingForm').action = 'index.php?page=reading&action=add';
        document.getElementById('modalTitle').innerText = 'Thêm Bài Đọc Mới';
        
        // Thêm mặc định 1 câu hỏi mẫu có 4 đáp án
        addQuestionBlock(null);
        modal.show();
    }

    // --- 2. MỞ MODAL SỬA ---
    function openEditModal(data) {
        document.getElementById('readingForm').action = 'index.php?page=reading&action=edit';
        document.getElementById('modalTitle').innerText = 'Sửa Bài Đọc';
        
        document.getElementById('readId').value = data.id;
        document.getElementById('title').value = data.title;
        document.getElementById('level').value = data.level;
        document.getElementById('passage').value = data.passage;
        
        container.innerHTML = '';
        const questions = JSON.parse(data.questions || '[]');
        
        if (questions.length > 0) {
            questions.forEach(q => addQuestionBlock(q));
        } else {
            addQuestionBlock(null);
        }
        
        modal.show();
    }

    // --- 3. TẠO KHỐI CÂU HỎI (DYNAMIC) ---
    function addQuestionBlock(data = null) {
        const qId = Date.now() + Math.random().toString(36).substr(2, 5); // ID duy nhất tạm thời cho radio name
        
        const qText = data ? data.question : '';
        const explain = data ? data.explanation : '';
        const opts = data ? data.options : ['', '', '', '']; // Mặc định 4 ô trống nếu tạo mới
        const correctIdx = data ? data.correct : 0;

        // Tạo HTML cho các đáp án
        let optionsHtml = '';
        opts.forEach((optText, index) => {
            optionsHtml += createOptionRowHTML(qId, index, optText, index == correctIdx);
        });

        const html = `
        <div class="question-item card mb-3 border-secondary border-opacity-25" data-qid="${qId}">
            <div class="card-body position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" onclick="this.closest('.question-item').remove()" title="Xóa câu hỏi này"></button>
                
                <h6 class="fw-bold text-secondary mb-2 bg-light d-inline-block px-2 rounded border">Câu hỏi</h6>
                <input type="text" class="form-control mb-3 fw-bold q-text" placeholder="Nhập nội dung câu hỏi..." value="${qText}" required>
                
                <div class="options-list mb-3">
                    ${optionsHtml}
                </div>

                <button type="button" class="btn btn-sm btn-outline-secondary border-dashed w-100 mb-3" onclick="addNewOptionRow(this, '${qId}')">
                    <i class="bi bi-plus-circle"></i> Thêm đáp án khác
                </button>

                <input type="text" class="form-control form-control-sm text-muted fst-italic q-explain" placeholder="Giải thích đáp án (Optional)..." value="${explain}">
            </div>
        </div>`;
        
        container.insertAdjacentHTML('beforeend', html);
    }

    // --- 4. TẠO HTML CHO 1 DÒNG ĐÁP ÁN ---
    function createOptionRowHTML(qId, index, value, isChecked) {
        return `
        <div class="input-group mb-2 option-row">
            <div class="input-group-text bg-white">
                <input class="form-check-input mt-0 q-correct" type="radio" name="radio_${qId}" ${isChecked ? 'checked' : ''}>
            </div>
            <input type="text" class="form-control q-opt" placeholder="Nhập đáp án..." value="${value}" required>
            <button type="button" class="btn btn-outline-danger" onclick="removeOptionRow(this)" tabindex="-1"><i class="bi bi-x"></i></button>
        </div>`;
    }

    // --- 5. HÀM THÊM ĐÁP ÁN MỚI (NÚT CON) ---
    function addNewOptionRow(btn, qId) {
        const listContainer = btn.previousElementSibling; // Div .options-list
        const newHtml = createOptionRowHTML(qId, listContainer.children.length, '', false);
        listContainer.insertAdjacentHTML('beforeend', newHtml);
    }

    // --- 6. HÀM XÓA ĐÁP ÁN ---
    function removeOptionRow(btn) {
        const row = btn.closest('.option-row');
        const container = row.parentElement;
        
        // Không cho xóa nếu chỉ còn 2 đáp án (để tránh lỗi logic)
        if (container.children.length <= 2) {
            alert("Mỗi câu hỏi cần ít nhất 2 đáp án!");
            return;
        }
        row.remove();
    }

    // --- 7. ĐÓNG GÓI DỮ LIỆU JSON TRƯỚC KHI LƯU ---
    function prepareJSON() {
        const questions = [];
        
        document.querySelectorAll('.question-item').forEach((item) => {
            const qText = item.querySelector('.q-text').value;
            const explanation = item.querySelector('.q-explain').value;
            
            const opts = [];
            let correct = 0;
            
            // Duyệt qua từng dòng đáp án trong câu hỏi đó
            item.querySelectorAll('.option-row').forEach((row, idx) => {
                const val = row.querySelector('.q-opt').value;
                opts.push(val);
                
                // Kiểm tra xem radio của dòng này có được check không
                if (row.querySelector('.q-correct').checked) {
                    correct = idx;
                }
            });

            questions.push({
                question: qText,
                options: opts,
                correct: correct,
                explanation: explanation
            });
        });
        
        document.getElementById('questionsJson').value = JSON.stringify(questions);
        return true;
    }
</script>