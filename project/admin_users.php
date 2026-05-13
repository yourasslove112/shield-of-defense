<?php
session_start();
require_once __DIR__ . '/bd.php';

// Проверка авторизации и прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Обработка действий с пользователями
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_user'])) {
        $user_id = $_POST['user_id'];
        // Не даем удалить самого себя
        if ($user_id != $_SESSION['user_id']) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = "Пользователь удален";
        } else {
            $error = "Нельзя удалить самого себя";
        }
    }
    
    if (isset($_POST['change_role'])) {
        $user_id = $_POST['user_id'];
        $new_role = $_POST['role'];
        // Не даем изменить роль самому себе (чтобы не потерять доступ)
        if ($user_id != $_SESSION['user_id']) {
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$new_role, $user_id]);
            $success = "Роль пользователя изменена";
        } else {
            $error = "Нельзя изменить свою роль";
        }
    }
}

// Получаем всех пользователей
$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - Щит Защиты</title>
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
        .alert-error {
            background: #ffebee;
            color: #d32f2f;
            border: 1px solid #ffcdd2;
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
        .btn-delete:hover {
            background: #f44336;
        }
        .role-select {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .btn-role {
            background: #1a2b3c;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        .btn-role:hover {
            background: #2a4b6c;
        }
        .role-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        .role-admin { background: #1a2b3c; color: white; }
        .role-user { background: #e9ecef; color: #333; }
        .search-box {
            margin-bottom: 20px;
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 8px;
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
                <a href="admin_users.php" class="active">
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
                <h2>👥 Управление пользователями</h2>
                <div>
                    <i class="fas fa-calendar-alt"></i> 
                    <?php echo date('d.m.Y H:i'); ?>
                </div>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="section">
                <h2><i class="fas fa-users"></i> Список пользователей</h2>
                
                <input type="text" id="searchInput" class="search-box" placeholder="🔍 Поиск по имени или email...">
                
                <table id="usersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?: '—'); ?></td>
                            <td>
                                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                    <span class="role-badge role-<?php echo $user['role']; ?>">
                                        <?php echo $user['role'] === 'admin' ? 'Админ' : 'Клиент'; ?>
                                    </span>
                                    <small style="color:#999;">(вы)</small>
                                <?php else: ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="role" class="role-select">
                                            <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>Клиент</option>
                                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Админ</option>
                                        </select>
                                        <button type="submit" name="change_role" class="btn-role">Сохранить</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <form method="POST" onsubmit="return confirm('Удалить пользователя <?php echo htmlspecialchars($user['name']); ?>?');">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" name="delete_user" class="btn-delete">
                                            <i class="fas fa-trash"></i> Удалить
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:#999;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="margin-top: 20px; text-align: right;">
                    <strong>Всего пользователей: <?php echo count($users); ?></strong>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Поиск по таблице
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#usersTable tbody tr');
            
            rows.forEach(row => {
                let name = row.cells[1].innerText.toLowerCase();
                let email = row.cells[2].innerText.toLowerCase();
                if (name.includes(filter) || email.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>