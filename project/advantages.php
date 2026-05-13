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
    <title>Щит Защиты - Наши преимущества</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .advantages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .advantage-card {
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
        
        .advantage-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.15);
        }
        
        .advantage-header {
            padding: 30px;
            text-align: center;
            color: white;
        }
        
        .advantage-header i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .advantage-header h3 {
            font-size: 1.5rem;
            margin: 0;
        }
        
        .advantage-content {
            padding: 25px;
        }
        
        .advantage-content p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .advantage-features {
            list-style: none;
            padding: 0;
        }
        
        .advantage-features li {
            padding: 8px 0;
            color: #555;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .advantage-features li i {
            color: #e9c46a;
            width: 20px;
        }
        
        .advantage-link {
            display: inline-block;
            margin-top: 15px;
            color: #1a2b3c;
            font-weight: 600;
            text-decoration: none;
        }
        
        .advantage-link i {
            transition: transform 0.3s;
        }
        
        .advantage-card:hover .advantage-link i {
            transform: translateX(5px);
        }
        
        /* Цвета для карточек */
        .card-1 .advantage-header { background: linear-gradient(135deg, #4CAF50, #45a049); }
        .card-2 .advantage-header { background: linear-gradient(135deg, #2196F3, #1976D2); }
        .card-3 .advantage-header { background: linear-gradient(135deg, #FF9800, #F57C00); }
        .card-4 .advantage-header { background: linear-gradient(135deg, #9C27B0, #7B1FA2); }
        
        .advantages-intro {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .advantages-intro p {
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
            <h2>Наши преимущества</h2>
            
            <div class="advantages-intro">
                <p>Почему более 1500 компаний и частных лиц доверяют нам свою безопасность</p>
            </div>
            
            <div class="advantages-grid">
                <!-- Карточка 1: Опытные сотрудники -->
                <a href="advantage-experts.php" class="advantage-card card-1">
                    <div class="advantage-header">
                        <i class="fas fa-user-graduate"></i>
                        <h3>Опытные сотрудники</h3>
                    </div>
                    <div class="advantage-content">
                        <p>Наши специалисты проходят строгий отбор и регулярное повышение квалификации.</p>
                        <ul class="advantage-features">
                            <li><i class="fas fa-check-circle"></i> Средний стаж - 8+ лет</li>
                            <li><i class="fas fa-check-circle"></i> Ежегодная аттестация</li>
                            <li><i class="fas fa-check-circle"></i> Специальная подготовка</li>
                        </ul>
                        <span class="advantage-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 2: Современное оборудование -->
                <a href="advantage-equipment.php" class="advantage-card card-2">
                    <div class="advantage-header">
                        <i class="fas fa-microchip"></i>
                        <h3>Современное оборудование</h3>
                    </div>
                    <div class="advantage-content">
                        <p>Используем только проверенное оборудование от ведущих мировых производителей.</p>
                        <ul class="advantage-features">
                            <li><i class="fas fa-check-circle"></i> IP-камеры 4K разрешения</li>
                            <li><i class="fas fa-check-circle"></i> Системы распознавания лиц</li>
                            <li><i class="fas fa-check-circle"></i> Мобильный мониторинг</li>
                        </ul>
                        <span class="advantage-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 3: Гибкие тарифы -->
                <a href="advantage-pricing.php" class="advantage-card card-3">
                    <div class="advantage-header">
                        <i class="fas fa-chart-line"></i>
                        <h3>Гибкие тарифы</h3>
                    </div>
                    <div class="advantage-content">
                        <p>Индивидуальный подход к каждому клиенту и оптимальные ценовые решения.</p>
                        <ul class="advantage-features">
                            <li><i class="fas fa-check-circle"></i> Индивидуальные скидки</li>
                            <li><i class="fas fa-check-circle"></i> Оплата под ваш бюджет</li>
                            <li><i class="fas fa-check-circle"></i> Бесплатная консультация</li>
                        </ul>
                        <span class="advantage-link">Подробнее <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                
                <!-- Карточка 4: Круглосуточная поддержка -->
                <a href="advantage-support.php" class="advantage-card card-4">
                    <div class="advantage-header">
                        <i class="fas fa-headset"></i>
                        <h3>Круглосуточная поддержка</h3>
                    </div>
                    <div class="advantage-content">
                        <p>Мы всегда на связи 24/7, готовы оперативно реагировать на любые ситуации.</p>
                        <ul class="advantage-features">
                            <li><i class="fas fa-check-circle"></i> Оперативное реагирование</li>
                            <li><i class="fas fa-check-circle"></i> Техподдержка 24/7</li>
                            <li><i class="fas fa-check-circle"></i> Аварийные выезды</li>
                        </ul>
                        <span class="advantage-link">Подробнее <i class="fas fa-arrow-right"></i></span>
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