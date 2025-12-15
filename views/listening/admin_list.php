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
        <h4 class="fw-bold text-dark m-0"><i class="bi bi-headphones me-2"></i>Quản lý Bài Nghe</h4>
        
        <div class="d-flex gap-2">
            <input type="text" id="adminSearchInput" class="form-control" placeholder="Tìm kiếm bài nghe..." style="width: 300px;">
            <button class="btn btn-primary fw-bold" onclick="openAddModal()">
                <i class="bi bi-plus-lg"></i> Thêm Mới
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="height: 75vh; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Title</th>
                            <th>Level</th>
                            <th>Topic</th>
                            <th>Audio</th>
                            <th>Transcript (Preview)</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exercises as $row): 
                            $jsonData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr class="search-row">
                            <td class="fw-bold text-primary search-title"><?= htmlspecialchars($row['title']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($row['level']) ?></span></td>
                            <td><span class="badge bg-info text-dark search-topic"><?= htmlspecialchars($row['topic']) ?></span></td>
                            <td>
                                <audio controls style="height: 30px; width: 200px;">
                                    <source src="<?= htmlspecialchars($row['audio_url']) ?>">
                                </audio>
                            </td>
                            <td class="text-truncate" style="max-width: 250px;"><?= htmlspecialchars($row['transcript']) ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning me-1" onclick='openEditModal(<?= $jsonData ?>)'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="index.php?page=listening&action=delete&id=<?= $row['id'] ?>" 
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

<div class="modal fade" id="listeningModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="listeningForm" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle">Thêm Bài Nghe</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="exId">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fw-bold small">Tiêu đề bài nghe</label>
                            <input type="text" class="form-control" name="title" id="title" required>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold small">Cấp độ</label>
                            <select class="form-select" name="level" id="level">
                                <option value="A1">A1 Beginner</option>
                                <option value="A2">A2 Elementary</option>
                                <option value="B1">B1 Intermediate</option>
                                <option value="B2">B2 Upper Int.</option>
                                <option value="C1">C1 Advanced</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold small">Chủ đề</label>
                            <input type="text" class="form-control" name="topic" id="topic" list="topicList" required>
                            <datalist id="topicList">
                                <option value="Daily Life">
                                <option value="Family & Friends">
                                <option value="Food & Drink">
                                <option value="Travel">
                            </datalist>
                        </div>
                        <div class="col-12">
                            <label class="fw-bold small">Transcript (Nội dung bài nghe)</label>
                            <textarea class="form-control" name="transcript" id="transcript" rows="6" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="fw-bold small">File Audio (MP3)</label>
                            <input type="file" class="form-control" name="audio" accept="audio/*">
                            <div id="audioPreview" class="mt-2 text-muted small"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-success">Lưu lại</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modalEl = document.getElementById('listeningModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('listeningForm');
    const title = document.getElementById('modalTitle');

    function openAddModal() {
        form.reset();
        document.getElementById('exId').value = '';
        document.getElementById('audioPreview').innerHTML = '';
        form.action = 'index.php?page=listening&action=add';
        title.innerText = 'Thêm Bài Nghe Mới';
        modal.show();
    }

    function openEditModal(data) {
        form.action = 'index.php?page=listening&action=edit';
        title.innerText = 'Sửa Bài Nghe: ' + data.title;
        
        document.getElementById('exId').value = data.id;
        document.getElementById('title').value = data.title;
        document.getElementById('level').value = data.level;
        document.getElementById('topic').value = data.topic;
        document.getElementById('transcript').value = data.transcript;
        
        if (data.audio_url) {
            document.getElementById('audioPreview').innerHTML = `File hiện tại: <a href="${data.audio_url}" target="_blank">Nghe thử</a>`;
        }
        
        modal.show();
    }

    document.getElementById('adminSearchInput').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.search-row').forEach(row => {
            const txt = row.innerText.toLowerCase();
            row.style.display = txt.includes(query) ? '' : 'none';
        });
    });
</script>