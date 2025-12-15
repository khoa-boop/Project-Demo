<?php 
$msg = $_SESSION['flash_msg'] ?? null;
unset($_SESSION['flash_msg']);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div style="height: 80px;"></div>

<div class="container-fluid px-4 py-4">
    
    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show">
            <?= htmlspecialchars($msg['text']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3 bg-white p-3 rounded shadow-sm">
        <h4 class="fw-bold text-dark m-0"><i class="bi bi-database-gear me-2"></i>Quản lý Từ Vựng</h4>
        
        <div class="d-flex gap-2">
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" id="adminSearchInput" class="form-control" placeholder="Tìm kiếm từ...">
            </div>
            
            <button class="btn btn-primary fw-bold" onclick="openAddModal()">
                <i class="bi bi-plus-lg"></i> Thêm Mới
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="height: 75vh; overflow-y: auto;">
                <table class="table table-bordered table-hover align-middle mb-0" id="vocabTable">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="15%">Word</th>
                            <th width="10%">Type</th>
                            <th width="20%">Meaning</th>
                            <th width="15%">Category</th>
                            <th width="10%">Image</th>
                            <th width="10%" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vocabs as $row): 
                            $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr class="vocab-row">
                            <td class="text-center text-muted"><?= $row['id'] ?></td>
                            <td class="fw-bold text-primary search-word"><?= htmlspecialchars($row['word']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['word_type']) ?></span></td>
                            <td class="search-mean"><?= htmlspecialchars($row['meaning']) ?></td>
                            <td><span class="badge bg-info text-dark search-cat"><?= htmlspecialchars($row['category']) ?></span></td>
                            <td class="text-center">
                                <?php if(!empty($row['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($row['image_url']) ?>" style="height: 30px; width: auto;">
                                <?php else: ?><span class="text-muted small">-</span><?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick='openEditModal(<?= $jsonData ?>)' title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="index.php?page=vocabulary&action=delete_vocab&id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Xóa từ này?')" title="Xóa">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-muted small">
            Tổng cộng: <strong><?= count($vocabs) ?></strong> từ vựng.
        </div>
    </div>
</div>

<div class="modal fade" id="vocabModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="vocabForm" enctype="multipart/form-data">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalTitle">Thêm từ vựng</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="vocabId">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="fw-bold small">Word (*)</label><input type="text" class="form-control" name="word" id="word" required></div>
                        <div class="col-md-6"><label class="fw-bold small">Meaning (*)</label><input type="text" class="form-control" name="meaning" id="meaning" required></div>
                        <div class="col-md-4">
                            <label class="fw-bold small">Type</label>
                            <select class="form-select" name="word_type" id="word_type">
                                <option value="noun">Noun</option><option value="verb">Verb</option>
                                <option value="adjective">Adjective</option><option value="adverb">Adverb</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold small">Category</label>
                            <select class="form-select" name="category" id="category">
                                <?php $cats = ['Schools', 'Examination', 'Extracurricular Activities', 'School Supplies', 'School Subjects', 'Body', 'Colours', 'Feelings', 'Family'];
                                foreach ($cats as $c) echo "<option value='$c'>$c</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-4"><label class="fw-bold small">IPA</label><input type="text" class="form-control" name="ipa" id="ipa"></div>
                        <div class="col-12"><label class="fw-bold small">Example</label><textarea class="form-control" name="example" id="example" rows="2"></textarea></div>
                        <div class="col-md-6"><label class="fw-bold small">Image</label><input type="file" class="form-control" name="image"><div id="imagePreview" class="mt-2"></div></div>
                        <div class="col-md-6"><label class="fw-bold small">Audio</label><input type="file" class="form-control" name="audio"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-success">Lưu dữ liệu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // JS Tìm kiếm & Modal (Giữ nguyên logic cũ)
    const modalEl = document.getElementById('vocabModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('vocabForm');
    const title = document.getElementById('modalTitle');

    document.getElementById('adminSearchInput').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.vocab-row').forEach(row => {
            const txt = row.innerText.toLowerCase();
            row.style.display = txt.includes(query) ? '' : 'none';
        });
    });

    function openAddModal() {
        form.reset(); document.getElementById('vocabId').value = '';
        document.getElementById('imagePreview').innerHTML = '';
        form.action = 'index.php?page=vocabulary&action=add_vocab';
        title.innerText = 'Thêm từ vựng mới';
        modal.show();
    }

    function openEditModal(data) {
        form.action = 'index.php?page=vocabulary&action=edit_vocab';
        title.innerText = 'Cập nhật: ' + data.word;
        document.getElementById('vocabId').value = data.id;
        document.getElementById('word').value = data.word;
        document.getElementById('meaning').value = data.meaning;
        document.getElementById('word_type').value = data.word_type;
        document.getElementById('category').value = data.category;
        document.getElementById('ipa').value = data.ipa;
        document.getElementById('example').value = data.example;
        if(data.image_url) document.getElementById('imagePreview').innerHTML = `<img src="${data.image_url}" height="40">`;
        modal.show();
    }
</script>