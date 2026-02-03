<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Coffee House Clone</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <style>
        :root {
            --tch-orange: #fb8d19;
            --text-white: #ffffff;
            --tch-black: #000000d9;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ===== HEADER PHỦ LÊN BANNER ===== */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: transparent;
            transition: all 0.4s ease-in-out;
            padding: 25px 0;
        }

        header.scrolled {
            background: #ffffff;
            padding: 12px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid #f1f1f1;
        }

        .header-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 20px;
            font-weight: 900;
            color: var(--text-white);
            text-decoration: none;
            transition: all 0.3s;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            display: inline-block;
        }

        .logo:hover {
            opacity: 0.8;
            transform: scale(1.02);
        }

        header.scrolled .logo {
            color: #000;
            text-shadow: none;
        }

        nav {
            display: flex;
            align-items: center;
        }

        nav a {
            color: var(--text-white);
            text-decoration: none;
            margin: 0 12px;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
            text-transform: uppercase;
        }

        header.scrolled nav a {
            color: #000;
            text-shadow: none;
        }

        nav a:hover {
            color: var(--tch-orange) !important;
        }

        .auth-group {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 22px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
            border: 1px solid #fff;
            display: inline-block;
        }

        .btn-login,
        .btn-register {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .btn:hover {
            background: #fff;
            color: var(--tch-orange) !important;
        }

        header.scrolled .btn {
            border: 1px solid var(--tch-orange);
            color: var(--tch-orange);
            background: transparent;
        }

        header.scrolled .btn:hover {
            background: var(--tch-orange);
            color: #fff !important;
        }

        .lang-switch {
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            margin-left: 15px;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        header.scrolled .lang-switch {
            color: #000;
        }

        /* --- Style bổ sung cho VI EN --- */
        .lang-btn {
            cursor: pointer;
            transition: 0.3s;
            opacity: 0.6;
        }

        .lang-btn.active {
            color: var(--tch-orange) !important;
            opacity: 1;
        }
    </style>
</head>

<body>
    <header id="main-nav">
        <div class="header-container">
            <a href="/coffee_house/public/index.php" class="logo">THE COFFEE HOUSE</a>

            <nav>
                <a href="/coffee_house/public/index.php" data-i18n="nav_home">Trang chủ</a>
                <a href="#" data-i18n="nav_news">Tin tức</a>
                <a href="#" data-i18n="nav_stores">Cửa hàng</a>
                <a href="#" data-i18n="nav_contact">Liên hệ</a>

                <div class="lang-switch">
                    <span id="lang-vi" class="lang-btn active" onclick="changeLanguage('vi')">VI</span>
                    <span style="opacity: 0.3">|</span>
                    <span id="lang-en" class="lang-btn" onclick="changeLanguage('en')">EN</span>
                </div>
            </nav>

            <div class="auth-group">
                <a href="/coffee_house/views/auth/login.php" class="btn btn-login" data-i18n="btn_login">Đăng nhập</a>
                <a href="/coffee_house/views/auth/register.php" class="btn btn-register" data-i18n="btn_register">Đăng
                    ký</a>
            </div>
        </div>
    </header>

    <script>
        // 1. Dữ liệu ngôn ngữ
        const translations = {
            vi: {
                nav_home: "Trang chủ",
                nav_news: "Tin tức",
                nav_stores: "Cửa hàng",
                nav_contact: "Liên hệ",
                btn_login: "Đăng nhập",
                btn_register: "Đăng ký"
            },
            en: {
                nav_home: "Home",
                nav_news: "News",
                nav_stores: "Stores",
                nav_contact: "Contact",
                btn_login: "Login",
                btn_register: "Register"
            }
        };

        // 2. Hàm chuyển đổi ngôn ngữ
        function changeLanguage(lang) {
            // Cập nhật giao diện nút VI EN
            document.querySelectorAll('.lang-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`lang-${lang}`).classList.add('active');

            // Lưu lựa chọn vào localStorage
            localStorage.setItem('preferred_lang', lang);

            // Duyệt qua các phần tử có data-i18n để thay đổi text
            const elements = document.querySelectorAll('[data-i18n]');
            elements.forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang][key]) {
                    el.innerText = translations[lang][key];
                }
            });
        }

        // 3. Tự động áp dụng ngôn ngữ khi load trang
        document.addEventListener('DOMContentLoaded', () => {
            const savedLang = localStorage.getItem('preferred_lang') || 'vi';
            changeLanguage(savedLang);
        });

        // 4. Logic scroll header cũ của bạn
        window.addEventListener('scroll', function () {
            const header = document.getElementById('main-nav');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    </script>
</body>

</html>