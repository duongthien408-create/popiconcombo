<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POP Icon Keys - Start with a POP</title>
    <meta name="description" content="Thêm điểm nhấn vào bàn làm việc của bạn với Bộ đôi POP Icon Combo, một bàn phím và chuột không dây thời trang, nhỏ gọn và có thể tùy chỉnh.">
    <meta property="og:title" content="Start with a POP">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://w.ladicdn.com/s850x850/67039600e73db90074ad7885/keyboard-20241010072016-wq0nc.png">
    <meta property="og:description" content="Thêm điểm nhấn vào bàn làm việc của bạn với Bộ đôi POP Icon Combo, một bàn phím và chuột không dây thời trang, nhỏ gọn và có thể tùy chỉnh.">
    <link rel="icon" type="image/x-icon" href="https://static.ladipage.net/67039600e73db90074ad7885/favicon-20241020033801-jz-sa.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 15px 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            height: 40px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #00a99d;
        }

        .btn-buy {
            background: linear-gradient(135deg, #00a99d 0%, #00c9b7 100%);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-buy:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 169, 157, 0.4);
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
        }

        .mobile-menu span {
            width: 25px;
            height: 3px;
            background: #333;
            border-radius: 3px;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #fdf6f0 0%, #e8f5f3 50%, #fff9e6 100%);
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 52px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .hero-text h1 span {
            color: #00a99d;
        }

        .hero-text p {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .hero-image {
            position: relative;
            text-align: center;
        }

        .hero-image img {
            max-width: 100%;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        /* Video Section */
        .video-section {
            padding: 80px 0;
            background: #1a1a2e;
        }

        .video-container {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        }

        .video-thumbnail {
            width: 100%;
            cursor: pointer;
            display: block;
        }

        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .play-button:hover {
            transform: translate(-50%, -50%) scale(1.1);
        }

        .play-button::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 25px solid #00a99d;
            border-top: 15px solid transparent;
            border-bottom: 15px solid transparent;
            margin-left: 5px;
        }

        /* Products Section */
        .products {
            padding: 100px 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 42px;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .section-title p {
            font-size: 18px;
            color: #666;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
        }

        .product-card {
            background: #f8f9fa;
            border-radius: 30px;
            padding: 40px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }

        .product-card img {
            max-width: 80%;
            height: 250px;
            object-fit: contain;
            margin-bottom: 25px;
        }

        .product-card h3 {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .product-card p {
            color: #666;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .product-price {
            font-size: 28px;
            font-weight: 800;
            color: #00a99d;
            margin-bottom: 20px;
        }

        .product-price .old-price {
            font-size: 18px;
            color: #999;
            text-decoration: line-through;
            margin-left: 10px;
            font-weight: 400;
        }

        /* Gallery Section */
        .gallery {
            padding: 100px 0;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }

        .gallery .section-title h2 {
            color: white;
        }

        .gallery .section-title p {
            color: rgba(255,255,255,0.7);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .gallery-item {
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s;
            aspect-ratio: 1;
        }

        .gallery-item:hover {
            transform: scale(1.05);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gallery-item:first-child {
            grid-column: span 2;
            grid-row: span 2;
        }

        /* Colors Section */
        .colors {
            padding: 100px 0;
            background: #fafafa;
        }

        .color-showcase {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            margin-top: 50px;
        }

        .color-option {
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .color-option:hover {
            transform: scale(1.1);
        }

        .color-option img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            margin-bottom: 15px;
        }

        .color-option span {
            display: block;
            font-weight: 600;
            color: #333;
        }

        /* Eco Section */
        .eco {
            padding: 100px 0;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        }

        .eco-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .eco-text h2 {
            font-size: 36px;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .eco-text p {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .eco-badges {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .eco-badges img {
            width: 80px;
            height: 80px;
        }

        .eco-image img {
            max-width: 100%;
            border-radius: 20px;
        }

        /* Specs Section */
        .specs {
            padding: 100px 0;
            background: #2c3e50;
            color: white;
        }

        .specs .section-title h2 {
            color: white;
        }

        .specs .section-title p {
            color: rgba(255,255,255,0.7);
        }

        .specs-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .spec-item {
            text-align: center;
            padding: 30px;
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
        }

        .spec-item .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .spec-item .value {
            font-size: 32px;
            font-weight: 800;
            color: #00a99d;
            margin-bottom: 5px;
        }

        .spec-item .label {
            font-size: 14px;
            color: rgba(255,255,255,0.7);
        }

        /* CTA Section */
        .cta {
            padding: 100px 0;
            background: linear-gradient(135deg, #00a99d 0%, #00c9b7 100%);
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .cta p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .cta .btn-cta {
            background: white;
            color: #00a99d;
            padding: 18px 50px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            display: inline-block;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .cta .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        /* Footer */
        .footer {
            background: #1a1a2e;
            color: white;
            padding: 60px 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-brand img {
            height: 40px;
            margin-bottom: 20px;
        }

        .footer-brand p {
            color: rgba(255,255,255,0.6);
            font-size: 14px;
            line-height: 1.8;
        }

        .footer-links h4 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #00a99d;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .footer-bottom p {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            max-width: 900px;
            width: 90%;
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: -40px;
            right: 0;
            color: white;
            font-size: 30px;
            cursor: pointer;
        }

        .modal iframe {
            width: 100%;
            aspect-ratio: 16/9;
            border: none;
            border-radius: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .mobile-menu {
                display: flex;
            }

            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 36px;
            }

            .hero-image {
                order: -1;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .gallery-item:first-child {
                grid-column: span 2;
                grid-row: span 1;
            }

            .features-grid,
            .specs-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .eco-content {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .section-title h2 {
                font-size: 32px;
            }

            .cta h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .hero-text h1 {
                font-size: 28px;
            }

            .specs-grid {
                grid-template-columns: 1fr;
            }

            .color-showcase {
                gap: 20px;
            }

            .color-option img {
                width: 100px;
                height: 100px;
            }
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <a href="#" class="logo">
                <img src="https://w.ladicdn.com/s500x350/67039600e73db90074ad7885/logo-20241007080722-yufbo.png" alt="POP Icon">
            </a>
            <ul class="nav-links">
                <li><a href="#products">San pham</a></li>
                <li><a href="#gallery">Bo suu tap</a></li>
                <li><a href="#colors">Mau sac</a></li>
                <li><a href="#specs">Thong so</a></li>
            </ul>
            <a href="#cta" class="btn-buy">Mua ngay</a>
            <div class="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text fade-in">
                    <h1>Start with a <span>POP</span></h1>
                    <p>Them diem nhan vao ban lam viec cua ban voi Bo doi POP Icon Combo, mot ban phim va chuot khong day thoi trang, nho gon va co the tuy chinh, voi cac Phim thao tac va Nut thao tac, go thoai mai va cuon nhanh.</p>
                    <a href="#products" class="btn-buy">Kham pha ngay</a>
                </div>
                <div class="hero-image fade-in">
                    <img src="https://w.ladicdn.com/s850x850/67039600e73db90074ad7885/keyboard-20241010072016-wq0nc.png" alt="POP Keys Keyboard">
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="video-section">
        <div class="container">
            <div class="video-container fade-in" id="videoContainer">
                <img src="https://w.ladicdn.com/s899x505/67039600e73db90074ad7885/thumb-16-9-copy-20241025091958-bwl4e.jpg" alt="Video Thumbnail" class="video-thumbnail">
                <div class="play-button" onclick="openVideo()"></div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="container">
            <div class="section-title fade-in">
                <h2>Bo suu tap POP Icon</h2>
                <p>Lua chon san pham phu hop voi phong cach cua ban</p>
            </div>
            <div class="products-grid">
                <div class="product-card fade-in">
                    <img src="https://w.ladicdn.com/s850x850/67039600e73db90074ad7885/keyboard-20241010072016-wq0nc.png" alt="POP Keys">
                    <h3>POP Keys</h3>
                    <p>Ban phim co khong day voi thiet ke retro va cac phim emoji tuy chinh</p>
                    <div class="product-price">
                        1.990.000d
                        <span class="old-price">2.490.000d</span>
                    </div>
                    <a href="#" class="btn-buy">Them vao gio</a>
                </div>
                <div class="product-card fade-in">
                    <img src="https://w.ladicdn.com/s600x600/67039600e73db90074ad7885/mouse-02-20241010072048-wellb.png" alt="POP Mouse">
                    <h3>POP Mouse</h3>
                    <p>Chuot khong day voi nut emoji va thiet ke thoi trang theo phong cach POP</p>
                    <div class="product-price">
                        890.000d
                        <span class="old-price">1.190.000d</span>
                    </div>
                    <a href="#" class="btn-buy">Them vao gio</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery" id="gallery">
        <div class="container">
            <div class="section-title fade-in">
                <h2>Bo suu tap hinh anh</h2>
                <p>Kham pha ve dep cua POP Icon trong moi goc nhin</p>
            </div>
            <div class="gallery-grid fade-in">
                <div class="gallery-item">
                    <img src="https://w.ladicdn.com/s900x950/67039600e73db90074ad7885/story-04-20241020033444-0hjrz.jpg" alt="Gallery 1">
                </div>
                <div class="gallery-item">
                    <img src="https://w.ladicdn.com/s600x600/67039600e73db90074ad7885/1-20241104051545-stlw7.jpg" alt="Gallery 2">
                </div>
                <div class="gallery-item">
                    <img src="https://w.ladicdn.com/s600x600/67039600e73db90074ad7885/5-20241104051546-wtxhd.jpg" alt="Gallery 3">
                </div>
                <div class="gallery-item">
                    <img src="https://w.ladicdn.com/s600x600/67039600e73db90074ad7885/4-20241104051545-4gowf.jpg" alt="Gallery 4">
                </div>
                <div class="gallery-item">
                    <img src="https://w.ladicdn.com/s600x600/67039600e73db90074ad7885/8-20241104051546-g1wuw.jpg" alt="Gallery 5">
                </div>
                <div class="gallery-item">
                    <img src="https://w.ladicdn.com/s600x600/67039600e73db90074ad7885/3-20241104051545-fzzkn.jpg" alt="Gallery 6">
                </div>
                <div class="gallery-item">
                    <img src="https://w.ladicdn.com/s600x600/67039600e73db90074ad7885/6-20241104051546-pvhy8.jpg" alt="Gallery 7">
                </div>
            </div>
        </div>
    </section>

    <!-- Colors Section -->
    <section class="colors" id="colors">
        <div class="container">
            <div class="section-title fade-in">
                <h2>5 Mau sac tuyet dep</h2>
                <p>Chon mau yeu thich de the hien phong cach rieng cua ban</p>
            </div>
            <div class="color-showcase fade-in">
                <div class="color-option">
                    <img src="https://w.ladicdn.com/s400x400/67039600e73db90074ad7885/square-8-20241025093121-llosf.jpg" alt="Rose">
                    <span>Heartbreaker Rose</span>
                </div>
                <div class="color-option">
                    <img src="https://w.ladicdn.com/s400x400/67039600e73db90074ad7885/square-7-20241025093121-_sdr9.jpg" alt="Lilac">
                    <span>Dreamy Lilac</span>
                </div>
                <div class="color-option">
                    <img src="https://w.ladicdn.com/s400x400/67039600e73db90074ad7885/square-6-20241025093121-7bdbc.jpg" alt="Mint">
                    <span>Fresh Mint</span>
                </div>
                <div class="color-option">
                    <img src="https://w.ladicdn.com/s400x400/67039600e73db90074ad7885/square-5-20241025093120-zcuyy.jpg" alt="Daydream">
                    <span>Daydream Blue</span>
                </div>
                <div class="color-option">
                    <img src="https://w.ladicdn.com/s400x400/67039600e73db90074ad7885/story-10-20241020033432-mow4u.jpg" alt="Cosmos">
                    <span>Cosmic Black</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Eco Section -->
    <section class="eco">
        <div class="container">
            <div class="eco-content">
                <div class="eco-text fade-in">
                    <h2>Thiet ke ben vung</h2>
                    <p>POP Icon Combo duoc thiet ke voi cam ket bao ve moi truong. Su dung nhua tai che va vat lieu co nguon goc ben vung, san pham duoc chung nhan trung hoa carbon.</p>
                    <div class="eco-badges">
                        <img src="https://w.ladicdn.com/67039600e73db90074ad7885/bieu-tuong-duoc-chung-nhan-trung-hoa-carbon-20241007085150-o_jnq.webp" alt="Carbon Neutral">
                        <img src="https://w.ladicdn.com/67039600e73db90074ad7885/bieu-tuong-dong-goi-co-trach-nhiem-20241007085150-tznhm.webp" alt="Responsible Packaging">
                        <img src="https://w.ladicdn.com/67039600e73db90074ad7885/bieu-tuong-nhom-co-ham-luong-carbon-thap-20241007085150-vkoaq.webp" alt="Low Carbon">
                        <img src="https://w.ladicdn.com/67039600e73db90074ad7885/bieu-tuong-nhua-tai-che-20241007085150-tjjvy.webp" alt="Recycled Plastic">
                    </div>
                </div>
                <div class="eco-image fade-in">
                    <img src="https://w.ladicdn.com/s950x850/67039600e73db90074ad7885/picture1-20241007082247-k5zts.png" alt="Eco Design">
                </div>
            </div>
        </div>
    </section>

    <!-- Specs Section -->
    <section class="specs" id="specs">
        <div class="container">
            <div class="section-title fade-in">
                <h2>Thong so ky thuat</h2>
                <p>Cong nghe tien tien trong thiet ke nho gon</p>
            </div>
            <div class="specs-grid fade-in">
                <div class="spec-item">
                    <div class="icon">&#128267;</div>
                    <div class="value">3 nam</div>
                    <div class="label">Thoi luong pin ban phim</div>
                </div>
                <div class="spec-item">
                    <div class="icon">&#128225;</div>
                    <div class="value">10m</div>
                    <div class="label">Pham vi ket noi</div>
                </div>
                <div class="spec-item">
                    <div class="icon">&#128268;</div>
                    <div class="value">3</div>
                    <div class="label">Thiet bi ket noi cung luc</div>
                </div>
                <div class="spec-item">
                    <div class="icon">&#9889;</div>
                    <div class="value">USB-C</div>
                    <div class="label">Sac nhanh</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="cta">
        <div class="container">
            <h2 class="fade-in">San sang POP up ban lam viec?</h2>
            <p class="fade-in">Dat hang ngay hom nay va nhan uu dai giam 20% cho combo ban phim + chuot!</p>
            <a href="#" class="btn-cta fade-in">Mua ngay - Giam 20%</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <img src="https://w.ladicdn.com/s500x350/67039600e73db90074ad7885/logo-20241007080722-yufbo.png" alt="POP Icon">
                    <p>Them mau sac va ca tinh vao khong gian lam viec cua ban voi bo doi ban phim va chuot thoi trang nhat.</p>
                </div>
                <div class="footer-links">
                    <h4>San pham</h4>
                    <ul>
                        <li><a href="#">POP Keys</a></li>
                        <li><a href="#">POP Mouse</a></li>
                        <li><a href="#">POP Combo</a></li>
                        <li><a href="#">Phu kien</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Ho tro</h4>
                    <ul>
                        <li><a href="#">Huong dan su dung</a></li>
                        <li><a href="#">Cau hoi thuong gap</a></li>
                        <li><a href="#">Bao hanh</a></li>
                        <li><a href="#">Lien he</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Cong ty</h4>
                    <ul>
                        <li><a href="#">Ve chung toi</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Tuyen dung</a></li>
                        <li><a href="#">Doi tac</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 POP Icon Combo. Tat ca quyen duoc bao luu.</p>
            </div>
        </div>
    </footer>

    <!-- Video Modal -->
    <div class="modal" id="videoModal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeVideo()">&times;</span>
            <iframe id="youtubeVideo" src="" allowfullscreen></iframe>
        </div>
    </div>

    <script>
        // Scroll animations
        const fadeElements = document.querySelectorAll('.fade-in');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => observer.observe(el));

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Video modal
        function openVideo() {
            const modal = document.getElementById('videoModal');
            const iframe = document.getElementById('youtubeVideo');
            iframe.src = 'https://www.youtube.com/embed/NMRrPzWRLfI?autoplay=1';
            modal.classList.add('active');
        }

        function closeVideo() {
            const modal = document.getElementById('videoModal');
            const iframe = document.getElementById('youtubeVideo');
            iframe.src = '';
            modal.classList.remove('active');
        }

        // Close modal on outside click
        document.getElementById('videoModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeVideo();
            }
        });

        // Mobile menu
        document.querySelector('.mobile-menu').addEventListener('click', function() {
            const navLinks = document.querySelector('.nav-links');
            if (navLinks.style.display === 'flex') {
                navLinks.style.display = 'none';
            } else {
                navLinks.style.display = 'flex';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '70px';
                navLinks.style.left = '0';
                navLinks.style.right = '0';
                navLinks.style.background = 'white';
                navLinks.style.flexDirection = 'column';
                navLinks.style.padding = '20px';
                navLinks.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
            }
        });
    </script>
</body>
</html>
