<?php
require_once __DIR__ . '/bd.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Получаем заказы пользователя
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои заказы - Щит Защиты</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .orders-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .orders-header {
            background: linear-gradient(135deg, #1a2b3c, #2a4b6c);
            color: white;
            padding: 40px;
            border-radius: 16px;
            margin-bottom: 30px;
        }
        .orders-header h1 { font-size: 2.2rem; margin-bottom: 10px; }
        .orders-table {
            width: 100%;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .orders-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
        }
        .orders-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        .orders-table tr:last-child td { border-bottom: none; }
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
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #1a2b3c;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .btn-back:hover { background: #2a4b6c; }
        .btn-new-order {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #e9c46a, #f4a261);
            color: #1a2b3c;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-left: 20px;
        }
        .empty-orders {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 16px;
        }
        .empty-orders i { font-size: 4rem; color: #ccc; margin-bottom: 20px; }
        .empty-orders p { color: #666; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="orders-container">
        <div class="orders-header">
            <h1>Мои заказы</h1>
            <p>История ваших заказов услуг</p>
        </div>
        
        <?php if (empty($orders)): ?>
            <div class="empty-orders">
                <i class="fas fa-box-open"></i>
                <h2>У вас пока нет заказов</h2>
                <p>Вы можете заказать любую услугу из нашего каталога</p>
                <a href="../usl.php" class="btn-new-order">Перейти к услугам</a>
                <a href="profile.php" class="btn-back" style="margin-left: 20px;">Вернуться в профиль</a>
            </div>
        <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>№ заказа</th>
                        <th>Услуга</th>
                        <th>Тип</th>
                        <th>Статус</th>
                        <th>Дата заказа</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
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
                                        echo $statuses[$order['status']];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="margin-top: 20px;">
                <a href="profile.php" class="btn-back">← Вернуться в профиль</a>
                <a href="../usl.php" class="btn-new-order">Новый заказ</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>