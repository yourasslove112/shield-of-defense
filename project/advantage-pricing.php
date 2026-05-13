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
    <title>Щит Защиты - Гибкие тарифы</title>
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
            <h2>Гибкие тарифы</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Для клиентов -->
                <div class="service-card" style="border-top-color: #00BCD4;">
                    <h3><i class="fas fa-chart-line"></i> Индивидуальный подход</h3>
                    <h4>Тарифы под любой бюджет</h4>
                    <p>Мы предлагаем гибкую систему ценообразования и индивидуальные условия для каждого клиента.</p>
                    
                    <h4>Наши тарифы:</h4>
                    <ul>
                        <li><strong>Эконом:</strong> Базовая охрана объектов (от 30 000 ₽/мес)</li>
                        <li><strong>Стандарт:</strong> Расширенный пакет услуг (от 50 000 ₽/мес)</li>
                        <li><strong>Премиум:</strong> Полный комплекс безопасности (от 100 000 ₽/мес)</li>
                        <li><strong>VIP:</strong> Индивидуальные решения для особо важных объектов</li>
                    </ul>
                    
                    <h4>Специальные предложения:</h4>
                    <p><strong>Скидки:</strong> Постоянным клиентам скидка до 20%</p>
                    <p><strong>Акции:</strong> Бесплатное оборудование при заключении договора на год</p>
                    <p><strong>Рассрочка:</strong> Оплата частями без процентов</p>
                </div>
                
                <!-- Карточка 2: Экономическая выгода -->
                <div class="service-card" style="border-top-color: #f44336;">
                    <h3><i class="fas fa-calculator"></i> Экономическая выгода</h3>
                    <h4>Почему выгодно работать с нами?</h4>
                    
                    <h4>Преимущества для бизнеса:</h4>
                    <ul>
                        <li>Снижение страховых взносов до 30%</li>
                        <li>Экономия на содержании собственной службы безопасности</li>
                        <li>Оптимизация налоговых расходов</li>
                        <li>Гибкая система оплаты (помесячно, поквартально)</li>
                    </ul>
                    
                    <h4>Бесплатные услуги:</h4>
                    <ul>
                        <li>Бесплатная консультация специалиста</li>
                        <li>Бесплатный аудит безопасности объекта</li>
                        <li>Бесплатное обучение персонала</li>
                    </ul>
                    
                    <h4>Акции для новых клиентов:</h4>
                    <p>При заключении договора - первый месяц обслуживания бесплатно!</p>
                </div>
            </div>
            
            <div class="con-btn">
                <button class="vxod-btn" onclick="window.location.href='index.php#contact'">Рассчитать стоимость</button>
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