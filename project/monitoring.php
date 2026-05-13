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
    <title>Щит Защиты - Мониторинг и видеонаблюдение</title>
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
            <h2>Мониторинг и видеонаблюдение</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Коммерческое предложение -->
                <div class="service-card" style="border-top-color: #4CAF50;">
                    <h3>Категория 1: Для сайта и коммерческих предложений</h3>
                    <h4>Заголовок:</h4>
                    <p>Мониторинг и видеонаблюдение от ЧОО "Щит Защиты". Полный контроль 24/7 без вашего участия.</p>
                    
                    <h4>Кратко и энергично:</h4>
                    <p>Ваш объект под неусыпным контролем! Наши специалисты следят за обстановкой в режиме реального времени. Любое нарушение — мгновенное реагирование групп задержания. Безопасность по подписке.</p>
                    
                    <h4>Что мы предлагаем:</h4>
                    <ul>
                        <li>Круглосуточный мониторинг объектов с помощью систем видеонаблюдения (IP, AHD, TVI).</li>
                        <li>Оперативное реагирование на тревожные события: проникновение, движение в нерабочее время, оставленные предметы.</li>
                        <li>Видеофиксация и архивирование всех событий.</li>
                        <li>Удаленный доступ к камерам для вас через безопасное мобильное приложение.</li>
                        <li>Интеграция с охранной и пожарной сигнализацией, контролем доступа.</li>
                    </ul>
                    
                    <h4>Почему выбирают наш мониторинг?</h4>
                    <p><strong>Профессиональные операторы:</strong> Наши сотрудники прошли специальную подготовку.</p>
                    <p><strong>«Умные» технологии:</strong> Используем системы видеоаналитики для автоматического обнаружения подозрительной активности.</p>
                    <p><strong>Экономия:</strong> Вам не нужно содержать собственный штат операторов.</p>
                    <p><strong>Эффективность:</strong> Мы не просто записываем видео, мы его анализируем в реальном времени.</p>
                </div>
                
                <!-- Карточка 2: Внутренние инструкции -->
                <div class="service-card" style="border-top-color: #2196F3;">
                    <h3>Категория 2: Для внутренних инструкций и регламентов</h3>
                    <h4>Регламент работы оператора службы мониторинга</h4>
                    
                    <h4>1. Общие положения:</h4>
                    <p>Оператор осуществляет непрерывный визуальный контроль охраняемых объектов с помощью систем видеонаблюдения с целью выявления и пресечения нарушений.</p>
                    
                    <h4>2. Должностные обязанности оператора:</h4>
                    <ul>
                        <li>Осуществлять постоянный мониторинг видеотрансляции с камер.</li>
                        <li>При получении тревожного сигнала немедленно идентифицировать характер нарушения.</li>
                        <li>Немедленно сообщать о нарушении старшему смены и группе быстрого реагирования (ГБР).</li>
                        <li>Вести журнал событий, фиксируя все тревожные инциденты.</li>
                        <li>Обеспечивать сохранность и конфиденциальность видеоархива.</li>
                        <li>Проверять работоспособность камер в начале смены.</li>
                    </ul>
                    
                    <h4>3. Порядок действий при обнаружении нарушений:</h4>
                    <p><strong>Проникновение на территорию:</strong> Зафиксировать направление движения нарушителя, его приметы. Немедленно сообщить ГБР.</p>
                    <p><strong>Срабатывание пожарной сигнализации:</strong> Немедленно сообщить в пожарную службу и приступить к анализу обстановки.</p>
                    <p><strong>Техническая неисправность камеры:</strong> Зафиксировать в журнале, сообщить технической службе.</p>
                    
                    <h4>4. Требования к видеоархиву:</h4>
                    <p>Строгое соблюдение сроков хранения видеоархива (не менее 30 суток). Выдача записей производится только по официальному запросу.</p>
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