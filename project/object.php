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
    <title>Щит Защиты - Охрана объектов</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .service-detail-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .service-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            border-top: 4px solid;
            transition: all 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.15);
        }
        
        .service-card h3 {
            color: #1a2b3c;
            font-size: 1.5rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .service-card h3 i {
            color: #e9c46a;
            font-size: 1.8rem;
        }
        
        .service-card h4 {
            color: #2a4b6c;
            margin: 20px 0 10px 0;
            font-size: 1.1rem;
        }
        
        .service-card p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .service-card ul {
            list-style: none;
            padding: 0;
        }
        
        .service-card ul li {
            padding: 8px 0;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .service-card ul li i {
            color: #e9c46a;
            width: 20px;
        }
        
        .price-tag {
            background: linear-gradient(135deg, #e9c46a, #f4a261);
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-top: 20px;
        }
        
        .price-tag strong {
            font-size: 1.5rem;
            color: #1a2b3c;
        }
        
        .con-btn {
            text-align: center;
            margin-top: 30px;
        }
        
        .vxod-btn {
            background: linear-gradient(135deg, #1a2b3c, #2a4b6c);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .vxod-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 43, 60, 0.3);
        }
        
        .arrow {
            margin-bottom: 20px;
        }
        
        .arrow a {
            color: #1a2b3c;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .arrow a:hover {
            color: #e9c46a;
        }
        
        @media (max-width: 768px) {
            .service-detail-content {
                grid-template-columns: 1fr;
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
                    <li><button class="nav-btn"><a href="index.php#about">О Нас</a></button></li>
                    <li><button class="nav-btn"><a href="usl.php#services">Услуги</a></button></li>
                    <li><button class="nav-btn"><a href="advantages.php#advantages">Преимущества</a></button></li>
                    <li><button class="nav-btn"><a href="index.php#contact">Контакты</a></button></li>
                    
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
            <h2>Охрана объектов</h2>
            
            <div class="service-detail-content">
                <!-- Карточка 1: Для клиентов -->
                <div class="service-card" style="border-top-color: #4CAF50;">
                    <h3><i class="fas fa-building"></i> Комплексная охрана объектов</h3>
                    <h4>Ваша безопасность — наша главная задача</h4>
                    <p>Мы обеспечиваем полный спектр услуг по охране объектов любой сложности: от небольших офисов до крупных промышленных предприятий.</p>
                    
                    <h4>Наши услуги включают:</h4>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Круглосуточное физическое наблюдение</li>
                        <li><i class="fas fa-check-circle"></i> Охрана периметра территории</li>
                        <li><i class="fas fa-check-circle"></i> Контроль пропускного режима</li>
                        <li><i class="fas fa-check-circle"></i> Патрулирование территории объекта</li>
                        <li><i class="fas fa-check-circle"></i> Видеонаблюдение в режиме 24/7</li>
                        <li><i class="fas fa-check-circle"></i> Оперативное реагирование на тревожные сигналы</li>
                    </ul>
                    
                    <h4>Наши преимущества:</h4>
                    <p><strong>Надежность:</strong> Опытные сотрудники с многолетним стажем.</p>
                    <p><strong>Оперативность:</strong> Группа быстрого реагирования прибывает за 5-7 минут.</p>
                    <p><strong>Современные технологии:</strong> Использование передовых систем безопасности.</p>
                    
                    <div class="price-tag">
                        <p>Стоимость охраны объекта:</p>
                        <strong>от 30 000 ₽/месяц</strong>
                    </div>
                </div>
                
                <!-- Карточка 2: Внутренняя инструкция -->
                <div class="service-card" style="border-top-color: #2196F3;">
                    <h3><i class="fas fa-clipboard-list"></i> Стандарты охраны объектов</h3>
                    <h4>Инструкция для сотрудников охраны</h4>
                    
                    <h4>Основные обязанности:</h4>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Обеспечение пропускного и внутриобъектового режима</li>
                        <li><i class="fas fa-check-circle"></i> Контроль доступа сотрудников и посетителей</li>
                        <li><i class="fas fa-check-circle"></i> Патрулирование территории согласно маршрутам</li>
                        <li><i class="fas fa-check-circle"></i> Мониторинг систем видеонаблюдения и сигнализации</li>
                        <li><i class="fas fa-check-circle"></i> Оперативное реагирование на тревожные сигналы</li>
                        <li><i class="fas fa-check-circle"></i> Взаимодействие с правоохранительными органами</li>
                    </ul>
                    
                    <h4>Требования к посту охраны:</h4>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Организация рабочего места согласно нормативам</li>
                        <li><i class="fas fa-check-circle"></i> Ведение журнала приема-сдачи дежурства</li>
                        <li><i class="fas fa-check-circle"></i> Наличие средств связи и оповещения</li>
                        <li><i class="fas fa-check-circle"></i> Комплект технической и служебной документации</li>
                    </ul>
                    
                    <h4>Порядок действий при ЧП:</h4>
                    <p><strong>При проникновении:</strong> Немедленно сообщить старшему смены, вызвать ГБР, приступить к задержанию.</p>
                    <p><strong>При пожаре:</strong> Вызвать пожарную службу, оповестить персонал, организовать эвакуацию.</p>
                    <p><strong>При угрозе взрыва:</strong> Обеспечить эвакуацию, вызвать спецслужбы, оцепить территорию.</p>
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