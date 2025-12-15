<?php
// topic_item_design.php
?>
<style>
    /* Card Style - Dark Mode Compatible */
    .topic-card {
        background: var(--bg-card); /* Theme aware */
        border: 1px solid var(--border-color);
        border-radius: 24px; overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%; display: flex; flex-direction: column; 
        box-shadow: 0 15px 35px var(--shadow-color);
    }
    .topic-card:hover { 
        transform: translateY(-15px); 
        box-shadow: 0 25px 50px rgba(106, 98, 210, 0.25); 
        border-color: var(--primary-color);
    }

    .card-img-wrapper { position: relative; height: 240px; overflow: hidden; border-bottom: 1px solid var(--border-color); }
    .card-img-top { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
    .topic-card:hover .card-img-top { transform: scale(1.1); }
    .img-overlay { position: absolute; bottom: 0; left: 0; right: 0; height: 50%; background: linear-gradient(to top, rgba(0,0,0,0.6), transparent); z-index: 1; }

    /* Icon Play */
    .play-icon {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0);
        width: 60px; height: 60px; background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(5px);
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        color: white; font-size: 2rem; z-index: 3; transition: transform 0.3s; border: 2px solid white;
    }
    .topic-card:hover .play-icon { transform: translate(-50%, -50%) scale(1); }

    .badge-part {
        position: absolute; top: 20px; left: 20px; z-index: 2;
        background: rgba(255, 255, 255, 0.95); color: #2d3436; padding: 8px 16px; border-radius: 30px;
        font-size: 0.8rem; font-weight: 800; font-family: 'Outfit', sans-serif; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .card-body { 
        padding: 2.5rem 2rem 2rem 2rem; 
        display: flex; flex-direction: column; flex-grow: 1; 
        text-align: center; align-items: center; 
        background: var(--bg-card); /* Theme aware */
    }
    
    .topic-title { 
        margin-top: 0; margin-bottom: 15px; 
        font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 1.4rem; 
        color: var(--text-main); /* Theme aware */
        line-height: 1.3; text-transform: capitalize; 
    }
    .topic-desc { 
        font-size: 1rem; 
        color: var(--text-muted); /* Theme aware */
        line-height: 1.6; margin-bottom: 30px; 
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; 
    }
    
    .start-btn { 
        margin-top: auto; width: 100%; 
        border: 2px solid var(--border-color); 
        color: var(--primary-color); 
        background: var(--bg-body); 
        border-radius: 50px; padding: 12px; font-weight: 700; transition: all 0.3s; text-decoration: none;
    }
    .topic-card:hover .start-btn { background: var(--primary-color); border-color: var(--primary-color); color: white; transform: scale(1.02); }
</style>

<div class="col-md-6 col-lg-4">
    <a href="index.php?page=speaking&action=practice&id=<?php echo $t['id']; ?>" class="text-decoration-none">
        <div class="topic-card">
            <div class="card-img-wrapper">
                <span class="badge-part"><?php echo $t['part']; ?></span>
                <div class="img-overlay"></div>
                <img src="<?php echo $t['image_url']; ?>" class="card-img-top" onerror="this.src='assets/images/default-speaking.png'">
                <div class="play-icon"><i class="bi bi-mic-fill"></i></div>
            </div>
            
            <div class="card-body">
                <h5 class="topic-title"><?php echo htmlspecialchars($t['title']); ?></h5>
                <p class="topic-desc"><?php echo htmlspecialchars($t['description']); ?></p>
                <div class="start-btn text-center">
                    Start Practice <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </div>
    </a>
</div>