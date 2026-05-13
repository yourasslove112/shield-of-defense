<?php
session_start();

// Проверяем, авторизован ли пользователь
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$isAdmin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Щит Защиты - Охранное предприятие</title>
    <!-- Подключаем ЕДИНЫЙ файл стилей -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 40px 40px;
        }
        
        /* ========== ОПТИМИЗИРОВАННАЯ ШАПКА ========== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        /* Логотип - компактный */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }
        
        .logo-img {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo-img img {
            max-width: 100%;
            height: auto;
        }
        
        .logo .name {
            font-size: 1.3rem;
            margin: 0;
            white-space: nowrap;
        }
        
        /* Навигация - компактная */
        .navigation {
            flex-shrink: 1;
        }
        
        .navigation ol {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        /* Единые стили для всех кнопок навигации */
        .nav-btn, .profile-btn, .admin-btn, .logout-btn {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            font-family: inherit;
            white-space: nowrap;
        }
        
        /* Базовый стиль для обычных кнопок */
        .nav-btn {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
        }
        
        /* Стиль для кнопки профиля */
        .profile-btn {
            background: #4CAF50;
            color: white;
        }
        
        .profile-btn:hover {
            background: #45a049;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
        }
        
        /* Стиль для кнопки админ-панели */
        .admin-btn {
            background: #ff9800;
            color: white;
        }
        
        .admin-btn:hover {
            background: #f57c00;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(255, 152, 0, 0.3);
        }
        
        /* Стиль для кнопки выхода */
        .logout-btn {
            background: #f44336;
            color: white;
        }
        
        .logout-btn:hover {
            background: #d32f2f;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(244, 67, 54, 0.3);
        }
        
        /* Текст приветствия - компактный */
        .welcome-text {
            color: #e9c46a;
            margin: 0 5px;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 4px 8px;
            background: rgba(0,0,0,0.2);
            border-radius: 20px;
            white-space: nowrap;
        }
        
        /* Остальные стили */
        .items2 a, .items1 a {
            text-decoration: none;
            color: #1a2b3c;
            display: block;
        }
        
        .items2 li, .items1 li {
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .items2 li:hover, .items1 li:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }
        
        .items2 li::after, .items1 li::after {
            content: '\f054';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: opacity 0.3s ease, right 0.3s ease;
            font-size: 0.8rem;
            color: #e9c46a;
        }
        
        .items2 li:hover::after, .items1 li:hover::after {
            opacity: 1;
            right: 15px;
        }
        
        /* Стили для кнопки "Все преимущества" */
        .advantages-more {
            text-align: center;
            margin-top: 30px;
        }
        
        .advantages-link {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #1a2b3c, #2a4b6c);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(26, 43, 60, 0.3);
        }
        
        .advantages-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 43, 60, 0.4);
            background: linear-gradient(135deg, #2a4b6c, #1a2b3c);
        }
        
        .advantages-link i {
            margin-left: 8px;
            transition: transform 0.3s;
        }
        
        .advantages-link:hover i {
            transform: translateX(5px);
        }
        
        .services-more {
            text-align: center;
            margin-top: 30px;
        }

        .services-link {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #1a2b3c, #2a4b6c);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(26, 43, 60, 0.3);
        }

        .services-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 43, 60, 0.4);
            background: linear-gradient(135deg, #2a4b6c, #1a2b3c);
        }

        .services-link i {
            margin-left: 8px;
            transition: transform 0.3s;
        }

        .services-link:hover i {
            transform: translateX(5px);
        }
        
        /* Контейнер */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Адаптив для мобильных устройств */
        @media (max-width: 900px) {
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .navigation ol {
                justify-content: center;
            }
        }
        
        @media (max-width: 650px) {
            .navigation ol {
                gap: 5px;
            }
            
            .nav-btn, .profile-btn, .admin-btn, .logout-btn {
                padding: 5px 10px;
                font-size: 0.75rem;
            }
            
            .welcome-text {
                font-size: 0.75rem;
            }
            
            .logo .name {
                font-size: 1.1rem;
            }
            
            .logo-img {
                width: 35px;
                height: 35px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header container">
            <div class="logo">
                <div class="logo-img"><a href="index.php"><img src="logo.png" alt="Щит Защиты"></a></div>
                <h1 class="name">Щит Защиты</h1>
            </div>
            <nav class="navigation">
                <ol>
                    <li><a href="#about" class="nav-btn">О Нас</a></li>
                    <li><a href="#services" class="nav-btn">Услуги</a></li>
                    <li><a href="#advantages" class="nav-btn">Преимущества</a></li>
                    <li><a href="#contact" class="nav-btn">Контакты</a></li>
                    
                    <?php if ($isLoggedIn): ?>
                        <!-- Показываем для авторизованного пользователя -->
                        <li><span class="welcome-text"><i class="fas fa-user"></i> <?php echo htmlspecialchars($userName); ?></span></li>
                        <li><a href="profile.php" class="profile-btn"><i class="fas fa-id-card"></i> Кабинет</a></li>
                        <?php if ($isAdmin): ?>
                            <li><a href="admin_dashboard.php" class="admin-btn"><i class="fas fa-shield-alt"></i> Админка</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
                    <?php else: ?>
                        <!-- Показываем для неавторизованного пользователя -->
                        <li><a href="login.php" class="nav-btn"><i class="fas fa-sign-in-alt"></i> Войти</a></li>
                        <li><a href="register.php" class="nav-btn"><i class="fas fa-user-plus"></i> Регистрация</a></li>
                    <?php endif; ?>
                </ol>
            </nav>
        </div>
    </header>

    <section id="about" class="section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <div class="section-header">
                        <span class="section-subtitle">О компании</span>
                        <h2 class="section-title">Щит Защиты</h2>
                        <div class="title-divider"></div>
                    </div>
                    <div class="about-features">
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                            <div class="feature-text"><h3>15+ лет опыта</h3><p>На рынке безопасности с 2009 года</p></div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-users"></i></div>
                            <div class="feature-text"><h3>500+ специалистов</h3><p>Профессиональная команда охраны</p></div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="feature-text"><h3>По всей России</h3><p>Работаем в 25+ регионах страны</p></div>
                        </div>
                    </div>
                    <div class="about-description">
                        <p>Мы предоставляем профессиональные услуги охраны объектов и личной охраны по всей России. Наши специалисты гарантируют безопасность и конфиденциальность.</p>
                        <p>Более 15 лет мы обеспечиваем защиту бизнеса, имущества и частных лиц, используя современные технологии и проверенные методики.</p>
                    </div>
                    <div class="about-stats">
                        <div class="stat-item"><div class="stat-number" data-count="1500">0</div><div class="stat-label">охраняемых объектов</div></div>
                        <div class="stat-item"><div class="stat-number" data-count="99">0</div><div class="stat-label">% клиентов довольны</div></div>
                        <div class="stat-item"><div class="stat-number" data-count="24">0</div><div class="stat-label">часа поддержка</div></div>
                    </div>
                </div>
                <div class="about-visual">
                    <div class="image-container">
                        <img src="security.jpg" alt="Наша команда специалистов" class="about-image">
                        <div class="image-overlay"><div class="overlay-content"><i class="fas fa-lock"></i><span>Ваша безопасность - наша миссия</span></div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section">
        <div class="container">
            <h2><a href="usl.php">Наши услуги</a></h2>
            <div class="services-preview">
                <ul class="items1">
                    <a href="object.php"><li id="security">Охрана объектов</li></a>
                    <a href="person.php"><li id="person">Личная охрана</li></a>
                    <a href="monitoring.php"><li id="monitoring">Мониторинг и видеонаблюдение</li></a>
                    <a href="post.php"><li id="post">Постовая охрана</li></a>
                    <a href="service.php"><li id="service">Обслуживание систем безопасности</li></a>
                    <a href="gbr.php"><li id="gbr">Оперативное реагирование (ГБР)</li></a>
                </ul>
                <div class="services-more">
                    <a href="usl.php" class="services-link">Все услуги <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section id="advantages" class="section">
        <div class="container">
            <h2><a href="advantages.php">Преимущества</a></h2>
            <ul class="items2">
                <a href="advantage-experts.php"><li>Опытные сотрудники</li></a>
                <a href="advantage-equipment.php"><li>Современное оборудование</li></a>
                <a href="advantage-pricing.php"><li>Гибкие тарифы</li></a>
                <a href="advantage-support.php"><li>Круглосуточная поддержка</li></a>
            </ul>
            <div class="advantages-more">
                <a href="advantages.php" class="advantages-link">Все преимущества <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section id="contact" class="section">
        <div class="container">
            <h2>Контакты</h2>
            <div class="contact-info">
                <div class="contact-item"><div class="contact-icon-large"><i class="fas fa-phone"></i></div><div><p>Телефон: +7 (939) 727-52-97</p></div></div>
                <div class="contact-item"><div class="contact-icon-large"><i class="fas fa-envelope"></i></div><div><p>Email: info@securitycompany.ru</p></div></div>
                <div class="contact-item"><div class="contact-icon-large"><i class="fas fa-map-marker-alt"></i></div><div><p>Адрес: г. Москва, ул. Охранная, д. 10</p></div></div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 Охранное предприятие "Щит Защиты". Все права защищены.</p>
        </div>
    </footer>

    <!-- Подключаем ЕДИНЫЙ файл скриптов -->
    <script src="js/script.js"></script>
</body>
</html>