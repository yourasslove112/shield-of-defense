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
    <title>Щит Защиты - Личная охрана</title>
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
            <h2>Личная охрана</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Для клиентов -->
                <div class="service-card" style="border-top-color: #FF9800;">
                    <h3>Категория 1: Для сайта и коммерческих предложений</h3>
                    <h4>Заголовок:</h4>
                    <p>Личная безопасность — высший приоритет. Ваш щит в мире неопределенности.</p>
                    
                    <h4>Кратко и убедительно:</h4>
                    <p>Мы обеспечиваем невидимый, но абсолютный контроль над обстановкой. Ваше спокойствие и безопасность — наша единственная задача. Полная конфиденциальность и индивидуальный подход.</p>
                    
                    <h4>Наши услуги включают:</h4>
                    <ul>
                        <li>Круглосуточное персональное сопровождение.</li>
                        <li>Организация безопасности в поездках и на мероприятиях.</li>
                        <li>Предварительная разведка маршрутов и мест посещения.</li>
                        <li>Физическая защита от любых посягательств.</li>
                        <li>Контроль за ближним и дальним окружением.</li>
                        <li>Обеспечение безопасности членов семьи, включая детей.</li>
                    </ul>
                    
                    <h4>Наш подход:</h4>
                    <p><strong>Незаметность:</strong> Мы действуем профессионально, не привлекая внимания.</p>
                    <p><strong>Проактивность:</strong> Наша цель — предупредить угрозу, а не бороться с последствиями.</p>
                    <p><strong>Этикет и коммуникация:</strong> Наши сотрудники — тактичные помощники.</p>
                </div>
                
                <!-- Карточка 2: Внутренняя инструкция -->
                <div class="service-card" style="border-top-color: #9C27B0;">
                    <h3>Категория 2: Кодекс телохранителя</h3>
                    <h4>Основные принципы работы специалиста по личной охране</h4>
                    
                    <h4>Принцип №1: Безопасность Принципала — превыше всего.</h4>
                    <p>Ваша жизнь, здоровье и благополучие Принципала — единственная и абсолютная ценность.</p>
                    
                    <h4>Проактивность и предвидение:</h4>
                    <p>Ваша задача — предвидеть и предотвратить угрозу. Всегда проводите предварительную разведку маршрутов.</p>
                    
                    <h4>Бдительность и наблюдение:</h4>
                    <p>Наблюдайте за окружением, а не за Принципалом. Ваша цель — выявить угрозу до того, как она станет реальной.</p>
                    
                    <h4>Действия в случае инцидента:</h4>
                    <p>Немедленное экранирование и эвакуация. Не вступать в бой, если можно избежать. Цель — спасти Принципала.</p>
                    
                    <h4>Внешний вид и поведение:</h4>
                    <p>Соответствуйте обстановке. Полная конфиденциальность. Все, что касается Принципала, — строжайшая тайна.</p>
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