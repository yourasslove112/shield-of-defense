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
    <title>Щит Защиты - Современное оборудование</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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
            <div class="arrow"><a href="advantages.php">&lArr; К преимуществам</a></div>
            <h2>Современное оборудование</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Для клиентов -->
                <div class="service-card" style="border-top-color: #FF9800;">
                    <h3><i class="fas fa-microchip"></i> Технологии безопасности</h3>
                    <h4>Мы используем лучшее оборудование</h4>
                    <p>Наши системы безопасности основаны на передовых технологиях от ведущих мировых производителей.</p>
                    
                    <h4>Наше оборудование:</h4>
                    <ul>
                        <li>IP-камеры с 4K разрешением и ночным видением</li>
                        <li>Датчики движения нового поколения</li>
                        <li>Системы распознавания лиц и номеров автомобилей</li>
                        <li>Мобильный мониторинг в реальном времени</li>
                        <li>Автоматизированные системы контроля доступа</li>
                        <li>Тепловизоры для ночного наблюдения</li>
                    </ul>
                    
                    <h4>Интеграция систем:</h4>
                    <p><strong>Единая платформа:</strong> Все системы объединены в единый центр управления.</p>
                    <p><strong>Удаленный доступ:</strong> Контроль безопасности через смартфон в любой точке мира.</p>
                </div>
                
                <!-- Карточка 2: Технические характеристики -->
                <div class="service-card" style="border-top-color: #9C27B0;">
                    <h3><i class="fas fa-chart-bar"></i> Технические преимущества</h3>
                    <h4>Почему наше оборудование лучше?</h4>
                    
                    <h4>Ключевые характеристики:</h4>
                    <ul>
                        <li>Высокая надежность и отказоустойчивость (99.9%)</li>
                        <li>Защита от взлома и несанкционированного доступа</li>
                        <li>Автоматическое резервное копирование данных</li>
                        <li>Интеллектуальные алгоритмы анализа видео</li>
                        <li>Энергонезависимость (до 72 часов автономной работы)</li>
                    </ul>
                    
                    <h4>Гарантийное обслуживание:</h4>
                    <ul>
                        <li>Бесплатное обслуживание в течение гарантийного срока</li>
                        <li>Оперативная замена оборудования</li>
                        <li>Регулярное обновление программного обеспечения</li>
                    </ul>
                </div>
            </div>
            
            <div class="con-btn">
                <button class="vxod-btn" onclick="window.location.href='index.php#contact'">Заказать услугу</button>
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