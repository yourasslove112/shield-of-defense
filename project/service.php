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
    <title>Щит Защиты - Обслуживание систем безопасности</title>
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
            <div class="arrow"><a href="usl.php">&lArr; К списку услуг</a></div>
            <h2>Обслуживание систем безопасности</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Профилактическое обслуживание -->
                <div class="service-card" style="border-top-color: #FFC107;">
                    <h3>Категория 1: Профилактическое (Плановое) обслуживание</h3>
                    <h4>Суть:</h4>
                    <p>Регулярные запланированные работы для предотвращения отказов.</p>
                    <h4>Ключевой принцип:</h4>
                    <p>"Предотвратить поломку"</p>
                    
                    <h4>Цель:</h4>
                    <p>Минимизация вероятности сбоев, продление срока службы оборудования.</p>
                    
                    <h4>Основные работы:</h4>
                    <ul>
                        <li><strong>Визуальный осмотр:</strong> Проверка целостности датчиков, кабелей.</li>
                        <li><strong>Чистка:</strong> Очистка линз камер, датчиков движения.</li>
                        <li><strong>Контрольные проверки:</strong> Тестовые срабатывания, проверка питания.</li>
                        <li><strong>Программное обслуживание:</strong> Обновление ПО, резервное копирование.</li>
                    </ul>
                    
                    <h4>Результат:</h4>
                    <p>Предсказуемость. Вы платите за спокойствие и минимизацию рисков.</p>
                </div>
                
                <!-- Карточка 2: Восстановительное обслуживание -->
                <div class="service-card" style="border-top-color: #F44336;">
                    <h3>Категория 2: Восстановительное (Аварийное) обслуживание</h3>
                    <h4>Суть:</h4>
                    <p>Срочные работы по устранению уже произошедших неисправностей.</p>
                    <h4>Ключевой принцип:</h4>
                    <p>"Исправить поломку"</p>
                    
                    <h4>Цель:</h4>
                    <p>Максимально быстрое восстановление защитных функций системы.</p>
                    
                    <h4>Основные работы:</h4>
                    <ul>
                        <li><strong>Диагностика:</strong> Поиск причины отказа.</li>
                        <li><strong>Ремонт или замена:</strong> Восстановление вышедшего из строя компонента.</li>
                        <li><strong>Пуско-наладочные работы:</strong> Настройка и тестирование после ремонта.</li>
                    </ul>
                    
                    <h4>Результат:</h4>
                    <p>Ликвидация угрозы. Система снова работает.</p>
                    
                    <h4>Аналогия:</h4>
                    <p>Как реагирование на тревогу — вызов группы быстрого реагирования.</p>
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