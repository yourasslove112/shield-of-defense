<?php
session_start();
require_once __DIR__ . '/bd.php';

// Проверка авторизации и прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Обработка действий с заказами
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $order_id = $_POST['order_id'];
        $new_status = $_POST['status'];
        
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $order_id]);
        $success = "Статус заказа #$order_id изменен на '" . getStatusName($new_status) . "'";
    }
    
    if (isset($_POST['delete_order'])) {
        $order_id = $_POST['order_id'];
        
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $success = "Заказ #$order_id удален";
    }
}

function getStatusName($status) {
    $statuses = [
        'new' => 'Новый',
        'processing' => 'В обработке',
        'completed' => 'Выполнен',
        'cancelled' => 'Отменен'
    ];
    return $statuses[$status] ?? $status;
}

// Получаем все заказы с данными пользователей
$stmt = $pdo->query("
    SELECT o.*, u.name as user_name, u.email as user_email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();

// Статистика по статусам
$statusStats = [
    'new' => 0,
    'processing' => 0,
    'completed' => 0,
    'cancelled' => 0
];
foreach ($orders as $order) {
    $statusStats[$order['status']]++;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление заказами - Щит Защиты</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #e8f5e8;
            color: #388e3c;
            border: 1px solid #c8e6c9;
        }
        .status-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        .filter-btn.active {
            background: #1a2b3c;
            color: white;
        }
        .filter-btn.all { background: #e9ecef; color: #333; }
        .filter-btn.new { background: #e3f2fd; color: #1976d2; }
        .filter-btn.processing { background: #fff3e0; color: #f57c00; }
        .filter-btn.completed { background: #e8f5e8; color: #388e3c; }
        .filter-btn.cancelled { background: #ffebee; color: #d32f2f; }
        
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .status-new { background: #e3f2fd; color: #1976d2; }
        .status-processing { background: #fff3e0; color: #f57c00; }
        .status-completed { background: #e8f5e8; color: #388e3c; }
        .status-cancelled { background: #ffebee; color: #d32f2f; }
        
        .status-select {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .btn-update {
            background: #1a2b3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        .btn-delete {
            background: #d32f2f;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
        }
        .stats-mini {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        .stat-mini {
            text-align: center;
            flex: 1;
        }
        .stat-mini .count {
            font-size: 1.8rem;
            font-weight: bold;
        }
        .stat-mini .label {
            font-size: 0.8rem;
            color: #666;
        }
    </style>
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
                <a href="admin_dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Дашборд
                </a>
                <a href="admin_users.php">
                    <i class="fas fa-users"></i> Пользователи
                </a>
                <a href="admin_orders.php" class="active">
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
                <h2>📦 Управление заказами</h2>
                <div>
                    <i class="fas fa-calendar-alt"></i> 
                    <?php echo date('d.m.Y H:i'); ?>
                </div>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="section">
                <h2><i class="fas fa-chart-pie"></i> Статистика по статусам</h2>
                <div class="stats-mini">
                    <div class="stat-mini">
                        <div class="count" style="color:#1976d2;"><?php echo $statusStats['new']; ?></div>
                        <div class="label">Новые</div>
                    </div>
                    <div class="stat-mini">
                        <div class="count" style="color:#f57c00;"><?php echo $statusStats['processing']; ?></div>
                        <div class="label">В обработке</div>
                    </div>
                    <div class="stat-mini">
                        <div class="count" style="color:#388e3c;"><?php echo $statusStats['completed']; ?></div>
                        <div class="label">Выполнены</div>
                    </div>
                    <div class="stat-mini">
                        <div class="count" style="color:#d32f2f;"><?php echo $statusStats['cancelled']; ?></div>
                        <div class="label">Отменены</div>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2><i class="fas fa-list"></i> Список заказов</h2>
                
                <div class="status-filter">
                    <button class="filter-btn all active" data-filter="all">Все (<?php echo count($orders); ?>)</button>
                    <button class="filter-btn new" data-filter="new">Новые (<?php echo $statusStats['new']; ?>)</button>
                    <button class="filter-btn processing" data-filter="processing">В обработке (<?php echo $statusStats['processing']; ?>)</button>
                    <button class="filter-btn completed" data-filter="completed">Выполнены (<?php echo $statusStats['completed']; ?>)</button>
                    <button class="filter-btn cancelled" data-filter="cancelled">Отменены (<?php echo $statusStats['cancelled']; ?>)</button>
                </div>
                
                <table id="ordersTable">
                    <thead>
                        <tr>
                            <th>№ заказа</th>
                            <th>Клиент</th>
                            <th>Email</th>
                            <th>Услуга</th>
                            <th>Тип</th>
                            <th>Статус</th>
                            <th>Дата заказа</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr data-status="<?php echo $order['status']; ?>">
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['user_email']); ?></td>
                            <td><?php echo htmlspecialchars($order['service_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['service_type']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" class="status-select">
                                        <option value="new" <?php echo $order['status'] == 'new' ? 'selected' : ''; ?>>Новый</option>
                                        <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>В обработке</option>
                                        <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Выполнен</option>
                                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Отменен</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-update">
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>
                            </td>
                            <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Удалить заказ #<?php echo $order['id']; ?>?');">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <button type="submit" name="delete_order" class="btn-delete">
                                        <i class="fas fa-trash"></i> Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px;">
                                <i class="fas fa-box-open" style="font-size: 3rem; color: #ccc;"></i>
                                <p>Нет заказов</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        // Фильтрация по статусам
        const filterBtns = document.querySelectorAll('.filter-btn');
        const rows = document.querySelectorAll('#ordersTable tbody tr');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Убираем активный класс у всех кнопок
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const filter = btn.dataset.filter;
                
                rows.forEach(row => {
                    if (filter === 'all') {
                        row.style.display = '';
                    } else {
                        const status = row.dataset.status;
                        if (status === filter) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>