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
    <title>Щит Защиты - Наши услуги</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .service-card-advantage {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .service-card-advantage:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.15);
        }
        
        .service-header {
            padding: 30px;
            text-align: center;
            color: white;
        }
        
        .service-header i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .service-header h3 {
            font-size: 1.5rem;
            margin: 0;
        }
        
        .service-content {
            padding: 25px;
        }
        
        .service-content p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .service-features {
            list-style: none;
            padding: 0;
        }
        
        .service-features li {
            padding: 8px 0;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .service-features li i {
            color: #e9c46a;
            width: 20px;
        }
        
        .service-link {
            display: inline-block;
            margin-top: 15px;
            color: #1a2b3c;
            font-weight: 600;
            text-decoration: none;
        }
        
        .service-link i {
            transition: transform 0.3s;
        }
        
        .service-card-advantage:hover .service-link i {
            transform: translateX(5px);
        }
        
        /* Цвета для карточек услуг */
        .service-1 .service-header { background: linear-gradient(135deg, #4CAF50, #45a049); }
        .service-2 .service-header { background: linear-gradient(135deg, #2196F3, #1976D2); }
        .service-3 .service-header { background: linear-gradient(135deg, #FF9800, #F57C00); }
        .service-4 .service-header { background: linear-gradient(135deg, #9C27B0, #7B1FA2); }
        .service-5 .service-header { background: linear-gradient(135deg, #00BCD4, #0097A7); }
        .service-6 .service-header { background: linear-gradient(135deg, #f44336, #d32f2f); }
        
        .services-intro {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .services-intro p {
            font-size: 1.1rem;
            color: #555;
            max-width: 800px;
            margin: 0 auto;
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
                    <li><button class="nav-btn"><a href="#about">О Нас</a></button></li>
                    <li><button class="nav-btn"><a href="#services">Услуги</a></button></li>
                    <li><button class="nav-btn"><a href="#advantages">Преимущества</a></button></li>
                    <li><button class="nav-btn"><a href="#contact">Контакты</a></button></li>
                    
                    <?php if ($isLoggedIn): ?>
                        <!-- Показываем для авторизованного пользователя -->
                        <li><span style="color: #e9c46a; margin: 0 10px;">Привет, <?php echo htmlspecialchars($userName); ?>!</span></li>
                        <li><a href="profile.php" class="profile-btn" style="text-decoration: none;">Личный кабинет</a></li>
                        <?php if ($isAdmin): ?>
                            <li><a href="admin_dashboard.php" class="admin-btn" style="text-decoration: none;">Админ-панель</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php" class="logout-btn" style="text-decoration: none;">Выйти</a></li>
                    <?php else: ?>
                        <!-- Показываем для неавторизованного пользователя - ведем на login.php -->
                        <li><a href="login.php" class="nav-btn" style="text-decoration: none; display: inline-block;">Войти</a></li>
                        <li><a href="register.php" class="nav-btn" style="text-decoration: none; display: inline-block;">Регистрация</a></li>
                    <?php endif; ?>
                </ol>
            </nav>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="arrow"><a href="index.php">&lArr; На главную</a></div>
            <h2>Наши услуги</h2>
            
            <div class="services-intro">
                <p>Профессиональные услуги безопасности для бизнеса и частных лиц</p>
            </div>
            
            <div class="services-grid">
                <!-- Карточка 1: Охрана объектов -->
                <a href="object.php" class="service-card-advantage service-1">
                    <div class="service-header">
                        <i class="fas fa-building"></i>
                        <h3>Охрана объектов</h3>
                    </div>
                    <div class="service-content">
                        <p>Комплексная защита коммерческих, промышленных и жилых объектов любой сложности.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Круглосуточное наблюдение</li>
                            <li><i class="fas fa-check-circle"></i> Физическая охрана периметра</li>
                            <li><i class="fas fa-check-circle"></i> Контроль доступа</li>
                        </ul>
                        <span class="service-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 2: Личная охрана -->
                <a href="person.php" class="service-card-advantage service-2">
                    <div class="service-header">
                        <i class="fas fa-user-shield"></i>
                        <h3>Личная охрана</h3>
                    </div>
                    <div class="service-content">
                        <p>Индивидуальная защита VIP-персон, бизнесменов и публичных людей.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Сопровождение 24/7</li>
                            <li><i class="fas fa-check-circle"></i> Разведка маршрутов</li>
                            <li><i class="fas fa-check-circle"></i> Охрана семьи и детей</li>
                        </ul>
                        <span class="service-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 3: Мониторинг и видеонаблюдение -->
                <a href="monitoring.php" class="service-card-advantage service-3">
                    <div class="service-header">
                        <i class="fas fa-video"></i>
                        <h3>Мониторинг и видеонаблюдение</h3>
                    </div>
                    <div class="service-content">
                        <p>Современные системы видеоконтроля с удаленным доступом.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> IP-камеры 4K</li>
                            <li><i class="fas fa-check-circle"></i> Распознавание лиц</li>
                            <li><i class="fas fa-check-circle"></i> Мобильный мониторинг</li>
                        </ul>
                        <span class="service-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 4: Постовая охрана -->
                <a href="post.php" class="service-card-advantage service-4">
                    <div class="service-header">
                        <i class="fas fa-user-clock"></i>
                        <h3>Постовая охрана</h3>
                    </div>
                    <div class="service-content">
                        <p>Выставление стационарных постов охраны на объектах различного назначения.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> КПП и пропускной режим</li>
                            <li><i class="fas fa-check-circle"></i> Патрулирование территории</li>
                            <li><i class="fas fa-check-circle"></i> Контроль за порядком</li>
                        </ul>
                        <span class="service-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 5: Обслуживание систем безопасности -->
                <a href="service.php" class="service-card-advantage service-5">
                    <div class="service-header">
                        <i class="fas fa-tools"></i>
                        <h3>Обслуживание систем безопасности</h3>
                    </div>
                    <div class="service-content">
                        <p>Техническое обслуживание и ремонт систем безопасности любой сложности.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Плановое ТО</li>
                            <li><i class="fas fa-check-circle"></i> Ремонт и настройка</li>
                            <li><i class="fas fa-check-circle"></i> Аварийный выезд</li>
                        </ul>
                        <span class="service-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 6: Оперативное реагирование (ГБР) -->
                <a href="gbr.php" class="service-card-advantage service-6">
                    <div class="service-header">
                        <i class="fas fa-truck-fast"></i>
                        <h3>Оперативное реагирование (ГБР)</h3>
                    </div>
                    <div class="service-content">
                        <p>Мобильные группы быстрого реагирования для экстренных ситуаций.</p>
                        <ul class="service-features">
                            <li><i class="fas fa-check-circle"></i> Прибытие за 5-7 минут</li>
                            <li><i class="fas fa-check-circle"></i> Круглосуточное дежурство</li>
                            <li><i class="fas fa-check-circle"></i> Координация с экстренными службами</li>
                        </ul>
                        <span class="service-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            </div>
            
            <div class="con-btn">
                <button class="vxod-btn" onclick="window.location.href='index.php#contact'">Связаться с нами</button>
            </div>
        </div>
    </section>
    
    <footer>
        <div class="container">
            <p>&copy; 2025 Охранное предприятие "Щит Защиты". Все права защищены.</p>
        </div>
    </footer>
    
    <script src="js/script.js"></script>
</body>
</html>