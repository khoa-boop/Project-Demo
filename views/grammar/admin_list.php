<?php 
$msg = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div style="height: 80px;"></div>

<div class="container-fluid px-4 py-4">
    
    <?php if ($msg): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="bi bi-check-circle me-2"></i> <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 bg-white p-3 rounded shadow-sm">
        <h4 class="fw-bold text-dark m-0"><i class="bi bi-journal-text me-2"></i>Quản lý Ngữ pháp</h4>
        
        <div class="d-flex gap-2">
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" id="adminSearchInput" class="form-control" placeholder="Tìm bài học...">
            </div>
            <button class="btn btn-primary fw-bold" onclick="openAddModal()">
                <i class="bi bi-plus-lg"></i> Thêm Bài Mới
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="height: 75vh; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="20%">Tiêu đề</th>
                            <th width="15%">Danh mục</th>
                            <th width="40%">Mô tả</th>
                            <th width="10%">Ảnh</th>
                            <th width="10%" class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="grammarTableBody">
                        <?php foreach ($grammarList as $row): 
                            // Mã hóa dữ liệu để đưa vào nút Sửa an toàn
                            $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr class="grammar-row">
                            <td class="text-center text-muted"><?= $row['id'] ?></td>
                            <td class="fw-bold text-primary search-title"><?= htmlspecialchars($row['title']) ?></td>
                            <td><span class="badge bg-info text-dark search-cat"><?= htmlspecialchars($row['category']) ?></span></td>
                            <td class="text-truncate" style="max-width: 300px;"><?= htmlspecialchars($row['description']) ?></td>
                            <td>
                                <?php if(!empty($row['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($row['image_url']) ?>" style="height: 30px; border-radius: 4px;">
                                <?php else: ?><span class="text-muted small">-</span><?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick='openEditModal(<?= $jsonData ?>)'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="index.php?page=grammar&action=delete_grammar&id=<?= $row['id'] ?>" 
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

<div class="modal fade" id="grammarModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="grammarForm" enctype="multipart/form-data">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalTitle">Thêm Bài Học</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="grammarId">
                    <input type="hidden" name="current_image" id="currentImage">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fw-bold small">Tiêu đề</label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold small">Danh mục</label>
                            <select class="form-select" name="category" id="category" required>
                                <option value="Tenses">Tenses (Các thì)</option>
                                <option value="Parts of Speech">Parts of Speech (Từ loại)</option>
                                <option value="Sentence Structure">Sentence Structure (Cấu trúc câu)</option>
                                <option value="Articles and Determiners">Articles (Mạo từ)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="fw-bold small">Mô tả ngắn</label>
                            <textarea class="form-control" name="description" id="description" rows="2" required></textarea>
                        </div>
                        
                        <div class="col-md-4"><label class="fw-bold small text-success">Khẳng định (+)</label><textarea class="form-control" name="affirmative" id="affirmative" rows="2"></textarea></div>
                        <div class="col-md-4"><label class="fw-bold small text-danger">Phủ định (-)</label><textarea class="form-control" name="negative" id="negative" rows="2"></textarea></div>
                        <div class="col-md-4"><label class="fw-bold small text-primary">Nghi vấn (?)</label><textarea class="form-control" name="question" id="question" rows="2"></textarea></div>
                        
                        <div class="col-md-6"><label class="fw-bold small">Dấu hiệu (Signs)</label><textarea class="form-control" name="signs" id="signs" rows="2"></textarea></div>
                        <div class="col-md-6"><label class="fw-bold small">Lưu ý (Notes)</label><textarea class="form-control" name="notes" id="notes" rows="2"></textarea></div>
                        
                        <div class="col-12">
                            <label class="fw-bold small">Bài tập (Format: Câu hỏi|Đáp án)</label>
                            <textarea class="form-control" name="practice" id="practice" rows="2"></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label class="fw-bold small">Hình ảnh minh họa</label>
                            <input type="file" class="form-control" name="image">
                            <div id="imagePreview" class="mt-2 text-muted small"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-success">Lưu dữ liệu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modalEl = document.getElementById('grammarModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('grammarForm');
    const title = document.getElementById('modalTitle');

    // 1. Mở Modal Thêm
    function openAddModal() {
        form.reset();
        document.getElementById('grammarId').value = '';
        document.getElementById('imagePreview').innerHTML = '';
        form.action = 'index.php?page=grammar&action=add_grammar';
        title.innerText = 'Thêm Bài Học Mới';
        modal.show();
    }

    // 2. Mở Modal Sửa (Điền dữ liệu cũ vào)
    function openEditModal(data) {
        form.action = 'index.php?page=grammar&action=edit_grammar&id=' + data.id;
        title.innerText = 'Chỉnh sửa: ' + data.title;
        
        // Điền các trường
        document.getElementById('grammarId').value = data.id;
        document.getElementById('currentImage').value = data.image_url || '';
        document.getElementById('title').value = data.title;
        document.getElementById('category').value = data.category;
        document.getElementById('description').value = data.description;
        document.getElementById('affirmative').value = data.affirmative;
        document.getElementById('negative').value = data.negative;
        document.getElementById('question').value = data.question;
        document.getElementById('signs').value = data.signs;
        document.getElementById('notes').value = data.notes;
        document.getElementById('practice').value = data.practice;

        // Preview ảnh cũ
        const imgDiv = document.getElementById('imagePreview');
        if (data.image_url) {
            imgDiv.innerHTML = `<img src="${data.image_url}" style="height:50px; border-radius:4px;"> <span>Ảnh hiện tại</span>`;
        } else {
            imgDiv.innerHTML = 'Chưa có ảnh';
        }

        modal.show();
    }

    // 3. Tìm kiếm nhanh
    document.getElementById('adminSearchInput').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.grammar-row').forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>