<?php
// topic_item_final.php
$icon = 'pencil-square';
if (stripos($t['type'], 'Email') !== false) $icon = 'envelope-paper-heart-fill';
if (stripos($t['type'], 'Sentence') !== false) $icon = 'chat-dots-fill';
if (stripos($t['type'], 'Essay') !== false || stripos($t['type'], 'Task 2') !== false) $icon = 'file-text-fill';
if (stripos($t['type'], 'Task 1') !== false) $icon = 'bar-chart-fill';
?>

<style>
    /* Card Style - Dark Mode Compatible */
    .topic-card { 
        background: var(--bg-card); /* Theme aware */
        border: 1px solid var(--border-color); 
        border-radius: 24px; overflow: hidden; 
        transition: all 0.4s; height: 100%; display: flex; flex-direction: column; 
        box-shadow: 0 15px 35px var(--shadow-color); 
    }
    .topic-card:hover { 
        transform: translateY(-15px); 
        box-shadow: 0 25px 50px rgba(255, 107, 107, 0.2); 
        border-color: #ff9f43;
    }
    
    .card-img-wrapper { position: relative; height: 220px; overflow: hidden; border-bottom: 1px solid var(--border-color); }
    .card-img-top { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
    .topic-card:hover .card-img-top { transform: scale(1.1); }
    
    .badge-type { 
        position: absolute; top: 20px; left: 20px; z-index: 2; 
        background: rgba(255, 255, 255, 0.95); color: #e17055; 
        padding: 8px 16px; border-radius: 30px; 
        font-size: 0.75rem; font-weight: 800; font-family: 'Outfit', sans-serif; 
        text-transform: uppercase; box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
    }
    
    .card-body { 
        padding: 2.5rem 2rem 2rem 2rem; 
        display: flex; flex-direction: column; flex-grow: 1; 
        text-align: center; align-items: center; 
        background: var(--bg-card); /* Theme aware */
    }
    
    .topic-title { 
        font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 1.3rem; 
        color: var(--text-main); /* Theme aware */
        margin-bottom: 12px; 
    }
    .topic-desc { 
        font-size: 0.95rem; color: var(--text-muted); /* Theme aware */
        line-height: 1.6; margin-bottom: 25px; 
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; 
    }
    
    .start-btn { 
        margin-top: auto; width: 100%; 
        border: 2px solid var(--border-color); 
        color: #ff9f43; 
        background: var(--bg-body); /* Theme aware */
        border-radius: 50px; padding: 12px; font-weight: 700; transition: all 0.3s; text-decoration: none; display: block; 
    }
    .topic-card:hover .start-btn { background: linear-gradient(135deg, #ff9f43, #ff6b6b); border-color: transparent; color: white; transform: scale(1.02); }

    /* Placeholder Icon Box */
    .placeholder-icon-box {
        width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
        background: var(--bg-body);
    }
    .placeholder-icon { font-size: 4rem; color: var(--text-muted); opacity: 0.3; }
</style>

<a href="index.php?page=writing&action=practice&id=<?php echo $t['id']; ?>" class="text-decoration-none">
    <div class="topic-card">
        <div class="card-img-wrapper">
            <span class="badge-type"><?php echo $t['type']; ?></span>
            
            <?php if (!empty($t['thumbnail_url'])): ?>
                <img src="<?php echo $t['thumbnail_url']; ?>" class="card-img-top" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="placeholder-icon-box" style="display: none;">
                    <i class="bi bi-<?php echo $icon; ?> placeholder-icon"></i>
                </div>
            <?php elseif (!empty($t['image_url'])): ?>
                <img src="<?php echo $t['image_url']; ?>" class="card-img-top" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="placeholder-icon-box" style="display: none;">
                    <i class="bi bi-<?php echo $icon; ?> placeholder-icon"></i>
                </div>
            <?php else: ?>
                <div class="placeholder-icon-box">
                    <i class="bi bi-<?php echo $icon; ?> placeholder-icon"></i>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card-body">
            <h5 class="topic-title text-truncate" style="max-width: 100%;"><?php echo htmlspecialchars($t['title']); ?></h5>
            <p class="topic-desc"><?php echo htmlspecialchars($t['description']); ?></p>
            <div class="start-btn">Viết ngay <i class="bi bi-arrow-right"></i></div>
        </div>
    </div>
</a>