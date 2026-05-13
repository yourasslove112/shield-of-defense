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
    <title>Щит Защиты - Круглосуточная поддержка</title>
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
            <h2>Круглосуточная поддержка</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Для клиентов -->
                <div class="service-card" style="border-top-color: #e9c46a;">
                    <h3><i class="fas fa-headset"></i> Всегда на связи</h3>
                    <h4>Поддержка 24/7/365</h4>
                    <p>Наша служба поддержки работает круглосуточно без выходных и праздничных дней.</p>
                    
                    <h4>Каналы связи:</h4>
                    <ul>
                        <li>Телефон горячей линии: +7 (939) 727-52-97</li>
                        <li>Экстренная кнопка SOS в мобильном приложении</li>
                        <li>Чат-поддержка на сайте 24/7</li>
                        <li>Telegram-бот для оперативной связи</li>
                        <li>Электронная почта с гарантией ответа за 15 минут</li>
                    </ul>
                    
                    <h4>Скорость реагирования:</h4>
                    <p><strong>На объекте:</strong> Группа быстрого реагирования прибывает за 5-7 минут</p>
                    <p><strong>Удаленно:</strong> Техническая поддержка решает проблему за 10-15 минут</p>
                </div>
                
                <!-- Карточка 2: Система реагирования -->
                <div class="service-card" style="border-top-color: #4CAF50;">
                    <h3><i class="fas fa-bell"></i> Система реагирования</h3>
                    <h4>Как мы работаем в экстренных ситуациях</h4>
                    
                    <h4>Протокол реагирования:</h4>
                    <ul>
                        <li>1 минута - прием сигнала тревоги</li>
                        <li>2 минуты - анализ ситуации</li>
                        <li>3 минуты - отправка группы реагирования</li>
                        <li>5-7 минут - прибытие на объект</li>
                    </ul>
                    
                    <h4>Дополнительные возможности:</h4>
                    <ul>
                        <li>Автоматическое оповещение клиента о статусе реагирования</li>
                        <li>Координация с экстренными службами (полиция, МЧС, скорая)</li>
                        <li>Видеофиксация всех действий</li>
                        <li>Детальный отчет о происшествии</li>
                    </ul>
                    
                    <h4>Гарантия качества:</h4>
                    <p>100% контроль качества обслуживания и ежемесячные отчеты</p>
                </div>
            </div>
            
            <div class="con-btn">
                <button class="vxod-btn" onclick="window.location.href='index.php#contact'">Связаться с поддержкой</button>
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