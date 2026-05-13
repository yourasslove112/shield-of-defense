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
    <title>Щит Защиты - Опытные сотрудники</title>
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
            <h2>Опытные сотрудники</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Для клиентов -->
                <div class="service-card" style="border-top-color: #4CAF50;">
                    <h3><i class="fas fa-user-graduate"></i> Профессионализм и опыт</h3>
                    <h4>Почему наши сотрудники лучшие?</h4>
                    <p>Мы гордимся нашей командой профессионалов, которые обеспечивают безопасность на высшем уровне.</p>
                    
                    <h4>Наши специалисты:</h4>
                    <ul>
                        <li>Средний стаж работы — более 8 лет</li>
                        <li>Проходят ежегодную аттестацию и переподготовку</li>
                        <li>Имеют специальную подготовку по охране объектов</li>
                        <li>Владеют навыками оказания первой медицинской помощи</li>
                        <li>Проходят психологическое тестирование</li>
                        <li>Регулярно участвуют в тренировках и учениях</li>
                    </ul>
                    
                    <h4>Отбор и обучение:</h4>
                    <p><strong>Многоступенчатый отбор:</strong> Каждый кандидат проходит проверку службой безопасности.</p>
                    <p><strong>Постоянное обучение:</strong> Регулярные курсы повышения квалификации и тренинги.</p>
                </div>
                
                <!-- Карточка 2: Внутренние стандарты -->
                <div class="service-card" style="border-top-color: #2196F3;">
                    <h3><i class="fas fa-clipboard-list"></i> Стандарты качества</h3>
                    <h4>Требования к сотрудникам охраны</h4>
                    
                    <h4>Обязательные требования:</h4>
                    <ul>
                        <li>Наличие удостоверения частного охранника</li>
                        <li>Отсутствие судимости и безупречная репутация</li>
                        <li>Отличная физическая подготовка</li>
                        <li>Знание законодательства об охранной деятельности</li>
                    </ul>
                    
                    <h4>Дополнительные компетенции:</h4>
                    <ul>
                        <li>Навыки работы с современными системами безопасности</li>
                        <li>Знание английского языка (для VIP-охраны)</li>
                        <li>Водительские права категории B</li>
                        <li>Навыки деловой этики и коммуникации</li>
                    </ul>
                    
                    <h4>Контроль качества:</h4>
                    <p>Регулярные проверки и аудит работы сотрудников обеспечивают стабильно высокое качество услуг.</p>
                </div>
            </div>
            
            <div class="con-btn">
                <button class="vxod-btn" onclick="window.location.href='index.php#contact'">Заказать услугу</button>
            </div>
        </div>
    </section>
    
    <div class="auth-forms" id="login-form">
        <div class="auth-form">
            <span class="close-btn" id="close-login">&times;</span>
            <h3>Вход в систему</h3>
            <form id="loginForm" action="login.php" method="POST">
                <div class="form-group"><label for="login-email">Email</label><input type="email" id="login-email" name="email" required placeholder="example@email.ru"></div>
                <div class="form-group"><label for="login-password">Пароль</label><input type="password" id="login-password" name="password" required placeholder="********"></div>
                <button type="submit" class="submit-btn">Войти</button>
                <div class="form-footer"><p>Нет аккаунта? <a href="#" id="show-register">Зарегистрироваться</a></p></div>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 Охранное предприятие "Щит Защиты". Все права защищены.</p>
        </div>
    </footer>
    
    <script src="js/script.js"></script>
</body>
</html>