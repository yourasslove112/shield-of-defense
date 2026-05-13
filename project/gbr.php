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
    <title>Щит Защиты - Оперативное реагирование (ГБР)</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <div class="arrow"><a href="usl.php">&lArr; К списку услуг</a></div>
            <h2>Оперативное реагирование (ГБР)</h2>
            <div class="service-detail-content">
                <!-- Карточка 1 -->
                <div class="service-card" style="border-top-color: #f44336;">
                    <h3>Категория 1: Силовое задержание</h3>
                    <h4>Ключевая задача:</h4>
                    <p>Немедленное пресечение тяжкого или особо тяжкого преступления, сопряженного с насилием.</p>
                    <h4>Типовые ситуации:</h4>
                    <ul>
                        <li>Вооруженное нападение, массовая стрельба.</li>
                        <li>Захват заложников.</li>
                        <li>Пресечение деятельности вооруженной группы.</li>
                    </ul>
                    <h4>Характеристики реагирования:</h4>
                    <p><strong>Приоритет:</strong> Скорость и силовое превосходство.<br>
                       <strong>Состав:</strong> Спецподразделение с тактической подготовкой.<br>
                       <strong>Оснащение:</strong> Штурмовое оружие, бронезащита, спецсредства.</p>
                </div>
                <!-- Карточка 2 -->
                <div class="service-card" style="border-top-color: #FF9800;">
                    <h3>Категория 2: Оперативное задержание</h3>
                    <h4>Ключевая задача:</h4>
                    <p>Быстрое задержание подозреваемых по «горячим следам». Акцент на законность и фиксацию доказательств.</p>
                    <h4>Типовые ситуации:</h4>
                    <ul>
                        <li>Задержание при получении взятки.</li>
                        <li>Захват с поличным при незаконной сделке.</li>
                        <li>Пресечение попытки уничтожить доказательства.</li>
                    </ul>
                    <h4>Характеристики реагирования:</h4>
                    <p><strong>Приоритет:</strong> Внезапность, законность, фиксация.<br>
                       <strong>Состав:</strong> Оперативная группа и группа силовой поддержки.<br>
                       <strong>Оснащение:</strong> Служебное оружие, средства видеофиксации.</p>
                </div>
            </div>
            <div class="con-btn">
                <form action="order_submit.php" method="POST">
                    <input type="hidden" name="service_type" value="Охрана объектов">
                    <input type="hidden" name="service_name" value="Охрана объектов">
                    <button type="submit" class="vxod-btn">Заказать услугу</button>
                </form>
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