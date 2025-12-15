<?php if (!isset($topics)) die("Thiếu dữ liệu topics."); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Topics - <?php echo htmlspecialchars($level); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Patrick+Hand&family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>

<style>
    .page-title { font-family: 'Patrick Hand', cursive; font-size: 3rem; color: var(--text-main); }

    .topic-item { 
        background: var(--bg-card); 
        border-radius: 20px; padding: 20px; margin-bottom: 20px; 
        border: 1px solid var(--border-color); 
        transition: 0.3s; display: flex; align-items: center; 
        text-decoration: none; color: var(--text-main); 
        box-shadow: 0 5px 15px var(--shadow-color);
    }
    .topic-item:hover { 
        transform: translateY(-5px); border-color: var(--primary-color); 
        box-shadow: 0 15px 30px rgba(106, 98, 210, 0.15); 
    }
    
    /* Box chứa Icon */
    .topic-icon-box { 
        width: 70px; height: 70px; border-radius: 16px; 
        flex-shrink: 0; margin-right: 20px;
        /* Light mode default */
        background: linear-gradient(135deg, #f0f4ff, #eef2ff); 
        color: #6a62d2;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; transition: 0.3s;
    }

    /* Dark mode override cho Icon Box */
    [data-theme="dark"] .topic-icon-box {
        background: rgba(106, 98, 210, 0.1);
        color: #8c85ff;
    }

    .topic-item:hover .topic-icon-box { 
        background: linear-gradient(135deg, #6a62d2, #8e44ad); 
        color: white; transform: rotate(-10deg);
    }

    .btn-play {
        width: 45px; height: 45px; border-radius: 50%;
        background: var(--bg-body); color: var(--text-muted);
        display: flex; align-items: center; justify-content: center;
        margin-left: auto; transition: 0.3s;
        border: 1px solid var(--border-color);
    }
    .topic-item:hover .btn-play { background: var(--primary-color); color: white; transform: scale(1.1); border-color: var(--primary-color); }
</style>

<div style="height: 40px;"></div>

<div class="container py-5">
    <div class="d-flex align-items-center mb-5">
        <a href="index.php?page=listening" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 50px; height: 50px; display:flex; align-items:center; justify-content:center; background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-color);"><i class="bi bi-arrow-left fs-5"></i></a>
        <div>
            <span class="badge bg-primary bg-opacity-10 text-primary mb-1">Level <?php echo htmlspecialchars($level); ?></span>
            <h2 class="fw-bold mb-0 page-title">Chọn chủ đề</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <?php 
            $iconMap = [
                'Daily Life' => 'alarm', 'Family & Friends' => 'people-fill', 'Food & Drink' => 'cup-hot-fill', 
                'Hobbies & Free Time' => 'controller', 'Places & Directions' => 'geo-alt-fill', 'Weather & Seasons' => 'cloud-sun-fill', 
                'Shopping & Clothes' => 'bag-heart-fill', 'Health & Body' => 'heart-pulse-fill', 'Time & Numbers' => '123', 
                'Travel & Holidays' => 'airplane-engines-fill', 'Past Events' => 'calendar-check', 'Future Plans' => 'calendar-event', 
                'Technology' => 'phone', 'Jobs & Work' => 'briefcase-fill'
            ];

            foreach ($topics as $item):
                $topicName = $item['topic'];
                $iconClass = $iconMap[$topicName] ?? 'headphones'; 
            ?>
            <a href="index.php?page=listening&level=<?php echo urlencode($level); ?>&topic=<?php echo urlencode($topicName); ?>" class="topic-item">
                <div class="topic-icon-box"><i class="bi bi-<?php echo $iconClass; ?>"></i></div>
                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1 fs-4 text-theme"><?php echo htmlspecialchars($topicName); ?></h5>
                    <span class="small" style="color: var(--text-muted);"><i class="bi bi-collection-play me-1"></i> <?php echo $item['total']; ?> bài tập</span>
                </div>
                <div class="btn-play"><i class="bi bi-play-fill fs-3"></i></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>