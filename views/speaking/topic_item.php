<div class="col-md-6 col-lg-4">
    <a href="index.php?page=speaking&action=practice&id=<?php echo $t['id']; ?>" class="text-decoration-none">
        <div class="topic-card position-relative">
            <span class="badge-part"><?php echo $t['part']; ?></span>
            <span class="badge-level badge bg-primary rounded-pill shadow">
                <?php echo $t['level']; ?>
            </span>
            
            <img src="<?php echo $t['image_url']; ?>" class="card-img-top" style="height: 220px; object-fit: cover;"
                 onerror="this.src='assets/images/default-speaking.png'">
            
            <div class="card-body p-4 d-flex flex-column">
                <h5 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($t['title']); ?></h5>
                <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    <?php echo htmlspecialchars($t['description']); ?>
                </p>
                <div class="mt-auto">
                    <button class="btn btn-outline-primary w-100 rounded-pill fw-bold">
                        Luyện ngay <i class="bi bi-arrow-right-short"></i>
                    </button>
                </div>
            </div>
        </div>
    </a>
</div>