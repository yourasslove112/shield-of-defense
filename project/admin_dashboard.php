<?php
session_start();
require_once __DIR__ . '/bd.php';

// Проверка авторизации и прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Получаем статистику
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$newOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'new'")->fetchColumn();

// Получаем список всех пользователей
$users = $pdo->query("SELECT id, name, email, phone, role, created_at FROM users ORDER BY id DESC")->fetchAll();

// Получаем последние заказы
$recentOrders = $pdo->query("
    SELECT o.*, u.name as user_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Щит Защиты</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-shield-alt" style="font-size: 2.5rem;"></i>
                <h3>Щит Защиты</h3>
                <p style="font-size: 0.8rem; opacity: 0.7;">Админ-панель</p>
            </div>
            <div class="sidebar-menu">
                <a href="admin_dashboard.php" class="active">
                    <i class="fas fa-tachometer-alt"></i> Дашборд
                </a>
                <a href="admin_users.php">
                    <i class="fas fa-users"></i> Пользователи
                </a>
                <a href="admin_orders.php">
                    <i class="fas fa-shopping-cart"></i> Заказы
                </a>
                <a href="profile.php">
                    <i class="fas fa-user"></i> Мой профиль
                </a>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Выйти
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <h2>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <div>
                    <i class="fas fa-calendar-alt"></i> 
                    <?php echo date('d.m.Y H:i'); ?>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users" style="font-size: 2rem; color: #e9c46a;"></i>
                    <h3><?php echo $totalUsers; ?></h3>
                    <p>Всего пользователей</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-shopping-cart" style="font-size: 2rem; color: #e9c46a;"></i>
                    <h3><?php echo $totalOrders; ?></h3>
                    <p>Всего заказов</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock" style="font-size: 2rem; color: #e9c46a;"></i>
                    <h3><?php echo $newOrders; ?></h3>
                    <p>Новых заказов</p>
                </div>
            </div>
            
            <!-- Users Table -->
            <div class="section">
                <h2><i class="fas fa-users"></i> Последние пользователи</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($users, 0, 5) as $user): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="role-badge role-<?php echo $user['role']; ?>">
                                    <?php echo $user['role'] === 'admin' ? 'Админ' : 'Клиент'; ?>
                                </span>
                            </td>
                            <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Orders Table -->
            <div class="section">
                <h2><i class="fas fa-shopping-cart"></i> Последние заказы</h2>
                <table>
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Клиент</th>
                            <th>Услуга</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['service_name']); ?></td>
                            <td>
                                <span class="status status-<?php echo $order['status']; ?>">
                                    <?php 
                                        $statuses = [
                                            'new' => 'Новый',
                                            'processing' => 'В обработке',
                                            'completed' => 'Выполнен',
                                            'cancelled' => 'Отменен'
                                        ];
                                        echo $statuses[$order['status']];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>