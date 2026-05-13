<?php
session_start();
require_once __DIR__ . '/bd.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Получаем данные пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Получаем заказы пользователя
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$isAdmin = ($user['role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет - Щит Защиты</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Шапка */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .logo-img {
            width: 45px;
            height: 45px;
        }

        .logo-img img {
            max-width: 100%;
            height: auto;
        }

        .logo .name {
            font-size: 1.3rem;
            margin: 0;
            color: white;
        }

        .navigation ol {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-btn, .profile-btn, .admin-btn, .logout-btn {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            font-family: inherit;
            white-space: nowrap;
        }

        .nav-btn {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .profile-btn {
            background: #4CAF50;
            color: white;
        }

        .profile-btn:hover {
            background: #45a049;
        }

        .admin-btn {
            background: #ff9800;
            color: white;
        }

        .admin-btn:hover {
            background: #f57c00;
        }

        .logout-btn {
            background: #f44336;
            color: white;
        }

        .logout-btn:hover {
            background: #d32f2f;
        }

        .welcome-text {
            color: #e9c46a;
            margin: 0 5px;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 4px 8px;
            background: rgba(0,0,0,0.2);
            border-radius: 20px;
            white-space: nowrap;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Основное содержимое */
        .profile-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-header {
            background: linear-gradient(135deg, #1a2b3c, #2a4b6c);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .profile-header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .profile-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .admin-badge {
            display: inline-block;
            background: #e9c46a;
            color: #1a2b3c;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 15px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }

        .profile-sidebar {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: fit-content;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #e9c46a, #f4a261);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            font-weight: bold;
            position: relative;
        }

        .admin-crown {
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 1.8rem;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.3));
            animation: crownFloat 2s ease-in-out infinite;
        }

        @keyframes crownFloat {
            0%, 100% { transform: translateX(-50%) translateY(0px); }
            50% { transform: translateX(-50%) translateY(-5px); }
        }

        .profile-name {
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #1a2b3c;
        }

        .profile-role {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

        .profile-menu {
            list-style: none;
        }

        .profile-menu li {
            margin-bottom: 8px;
        }

        .profile-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            border-radius: 8px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .profile-menu a:hover {
            background: #f0f4f8;
            transform: translateX(5px);
        }

        .profile-menu a.active {
            background: #1a2b3c;
            color: white;
        }

        .profile-menu i {
            width: 20px;
        }

        .profile-content {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .section-title {
            font-size: 1.3rem;
            color: #1a2b3c;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #eee;
        }

        .info-grid {
            display: grid;
            gap: 15px;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 8px;
            flex-wrap: wrap;
        }

        .info-label {
            width: 130px;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        .info-value {
            color: #333;
            flex: 1;
            font-size: 0.95rem;
        }

        .edit-btn {
            padding: 6px 18px;
            background: #1a2b3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
            font-size: 0.85rem;
        }

        .edit-btn:hover {
            background: #2a4b6c;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .orders-table th {
            text-align: left;
            padding: 12px;
            background: #f8f9fa;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        .orders-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-new { background: #e3f2fd; color: #1976d2; }
        .status-processing { background: #fff3e0; color: #f57c00; }
        .status-completed { background: #e8f5e8; color: #388e3c; }
        .status-cancelled { background: #ffebee; color: #d32f2f; }

        .btn-order {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #e9c46a, #f4a261);
            color: #1a2b3c;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.3s;
            font-size: 0.9rem;
        }

        .btn-order:hover {
            transform: translateY(-2px);
        }

        .admin-panel-link {
            margin-top: 20px;
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .admin-panel-link a {
            display: inline-block;
            padding: 8px 20px;
            background: #d32f2f;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .admin-panel-link a:hover {
            background: #f44336;
        }

        .empty-orders {
            text-align: center;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .empty-orders i {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 15px;
        }

        .empty-orders p {
            color: #666;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
            
            .info-item {
                flex-direction: column;
                gap: 10px;
            }
            
            .info-label {
                width: 100%;
            }
            
            .edit-btn {
                width: 100%;
                text-align: center;
            }
            
            .orders-table {
                overflow-x: auto;
                display: block;
            }
            
            .profile-header h1 {
                font-size: 1.3rem;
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
                    <li><a href="index.php#about" class="nav-btn">О Нас</a></li>
                    <li><a href="usl.php" class="nav-btn">Услуги</a></li>
                    <li><a href="advantages.php" class="nav-btn">Преимущества</a></li>
                    <li><a href="index.php#contact" class="nav-btn">Контакты</a></li>
                    <li><span class="welcome-text"><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['name']); ?></span></li>
                    <?php if ($isAdmin): ?>
                        <li><a href="admin_dashboard.php" class="admin-btn"><i class="fas fa-shield-alt"></i> Админка</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Выход</a></li>
                </ol>
            </nav>
        </div>
    </header>

    <div class="profile-container">
        <div class="profile-header">
            <h1>
                Личный кабинет
                <?php if ($isAdmin): ?>
                    <span class="admin-badge"><i class="fas fa-shield-alt"></i> Администратор</span>
                <?php else: ?>
                    <span class="admin-badge" style="background: #4CAF50;"><i class="fas fa-user"></i> Клиент</span>
                <?php endif; ?>
            </h1>
            <p>Добро пожаловать, <?php echo htmlspecialchars($user['name']); ?>!</p>
        </div>
        
        <div class="profile-grid">
            <div class="profile-sidebar">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    <?php if ($isAdmin): ?>
                        <div class="admin-crown">👑</div>
                    <?php endif; ?>
                </div>
                <div class="profile-name"><?php echo htmlspecialchars($user['name']); ?></div>
                <div class="profile-role">
                    <?php echo $isAdmin ? '👑 Администратор системы' : '👤 Клиент'; ?>
                </div>
                
                <ul class="profile-menu">
                    <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Профиль</a></li>
                    <li><a href="profile.php?tab=orders"><i class="fas fa-history"></i> Мои заказы</a></li>
                    <li><a href="profile-edit.php"><i class="fas fa-cog"></i> Настройки</a></li>
                </ul>
                
                <?php if ($isAdmin): ?>
                    <div class="admin-panel-link">
                        <a href="admin_dashboard.php"><i class="fas fa-shield-alt"></i> Перейти в админ-панель</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="profile-content">
                <?php if (isset($_GET['tab']) && $_GET['tab'] === 'orders'): ?>
                    <!-- Вкладка "Мои заказы" -->
                    <h2 class="section-title"><i class="fas fa-shopping-cart"></i> Мои заказы</h2>
                    
                    <?php if (empty($orders)): ?>
                        <div class="empty-orders">
                            <i class="fas fa-box-open"></i>
                            <p>У вас пока нет заказов</p>
                            <a href="usl.php" class="btn-order">Заказать услугу</a>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Услуга</th>
                                        <th>Тип</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['service_name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['service_type']); ?></td>
                                        <td>
                                            <span class="status status-<?php echo $order['status']; ?>">
                                                <?php 
                                                    $statuses = [
                                                        'new' => 'Новый',
                                                        'processing' => 'В обработке',
                                                        'completed' => 'Выполнен',
                                                        'cancelled' => 'Отменен'
                                                    ];
                                                    echo isset($statuses[$order['status']]) ? $statuses[$order['status']] : $order['status'];
                                                ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <!-- Вкладка "Профиль" -->
                    <h2 class="section-title"><i class="fas fa-info-circle"></i> Информация профиля</h2>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Имя:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['name']); ?></span>
                            <a href="profile-edit.php" class="edit-btn">Изменить</a>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Телефон:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['phone'] ?: 'Не указан'); ?></span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Роль:</span>
                            <span class="info-value"><?php echo $isAdmin ? 'Администратор' : 'Клиент'; ?></span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Дата регистрации:</span>
                            <span class="info-value"><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></span>
                        </div>
                    </div>
                    
                    <h2 class="section-title" style="margin-top: 30px;"><i class="fas fa-clock"></i> Последние заказы</h2>
                    
                    <?php if (empty($orders)): ?>
                        <div class="empty-orders">
                            <i class="fas fa-box-open"></i>
                            <p>У вас пока нет заказов</p>
                            <a href="usl.php" class="btn-order">Заказать услугу</a>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>Услуга</th>
                                        <th>Тип</th>
                                        <th>Статус</th>
                                        <th>Дата</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['service_name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['service_type']); ?></td>
                                        <td>
                                            <span class="status status-<?php echo $order['status']; ?>">
                                                <?php echo isset($statuses[$order['status']]) ? $statuses[$order['status']] : $order['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d.m.Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($orders) > 5): ?>
                            <div style="margin-top: 15px; text-align: right;">
                                <a href="profile.php?tab=orders" style="color: #1a2b3c; text-decoration: none;">Показать все заказы →</a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer style="background: #1a2b3c; color: white; padding: 20px 0; margin-top: 40px;">
        <div class="container">
            <p>&copy; 2025 Охранное предприятие "Щит Защиты". Все права защищены.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>