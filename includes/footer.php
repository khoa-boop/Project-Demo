<style>
    /* Sử dụng biến CSS để tự động đổi màu theo giao diện */
    .footer-custom {
        background: var(--bg-card); /* Đổi thành biến nền thẻ */
        border-top: 1px solid var(--border-color); /* Đổi thành biến viền */
        padding: 60px 0 30px;
        margin-top: auto;
        color: var(--text-main); /* Đổi thành biến màu chữ chính */
        font-family: 'Be Vietnam Pro', sans-serif;
        transition: all 0.3s ease;
    }

    .footer-brand {
        font-family: 'Be Vietnam Pro', sans-serif;
        font-weight: 800;
        font-size: 1.5rem;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
        margin-bottom: 15px;
    }

    .footer-desc {
        color: var(--text-muted); /* Màu chữ mờ */
        font-size: 0.95rem;
        line-height: 1.6;
        max-width: 300px;
    }

    .footer-heading {
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--text-main);
        font-size: 1.1rem;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links a {
        color: var(--text-muted);
        text-decoration: none;
        transition: all 0.2s;
        font-size: 0.95rem;
    }

    .footer-links a:hover {
        color: var(--primary-color);
        padding-left: 5px;
    }

    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px; height: 40px;
        border-radius: 50%;
        background: var(--bg-body); /* Nền nút mạng xã hội trùng màu nền body */
        border: 1px solid var(--border-color);
        color: var(--primary-color);
        margin-right: 10px;
        transition: 0.3s;
        font-size: 1.1rem;
    }

    .social-links a:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateY(-3px);
    }

    .copyright {
        border-top: 1px solid var(--border-color);
        margin-top: 50px;
        padding-top: 25px;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.9rem;
    }
</style>

<footer class="footer-custom">
    <div class="container">
        <div class="row g-5">
            
            <div class="col-lg-4 col-md-6">
                <a href="index.php" class="text-decoration-none">
                    <span class="footer-brand">EngVerse</span>
                </a>
                <p class="footer-desc">
                    Nền tảng học tiếng Anh thông minh tích hợp AI, giúp bạn chinh phục 4 kỹ năng Nghe - Nói - Đọc - Viết một cách dễ dàng và hiệu quả nhất.
                </p>
                <div class="social-links mt-4">
                    <a href="https://www.facebook.com/hganh0901" target="_blank">
    <i class="bi bi-facebook"></i>
</a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Khám phá</h5>
                <ul class="footer-links">
                    <li><a href="index.php?page=home">Trang chủ</a></li>
                    <li><a href="index.php?page=vocabulary">Từ vựng</a></li>
                    <li><a href="index.php?page=grammar">Ngữ pháp</a></li>
                    <li><a href="index.php?page=leaderboard">Xếp hạng</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Luyện tập</h5>
                <ul class="footer-links">
                    <li><a href="index.php?page=listening">Listening</a></li>
                    <li><a href="index.php?page=speaking">Speaking (AI)</a></li>
                    <li><a href="index.php?page=reading">Reading</a></li>
                    <li><a href="index.php?page=writing">Writing (AI)</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h5 class="footer-heading">Liên hệ</h5>
                <ul class="footer-links">
                    <li><i class="bi bi-geo-alt me-2 text-primary"></i> HUTECH University, TP. Hồ Chí Minh, Việt Nam</li>
                    <li><i class="bi bi-envelope me-2 text-primary"></i> support@engverse.com</li>
                    <li><i class="bi bi-telephone me-2 text-primary"></i> +84 868 873 845</li>
                </ul>
                <div class="mt-4">
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-4">Đăng ký tư vấn</a>
                </div>
            </div>

        </div>

        <div class="copyright">
            &copy; <?php echo date("Y"); ?> EngVerse. All rights reserved. Designed with <i class="bi bi-heart-fill text-danger"></i> for Learners.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>