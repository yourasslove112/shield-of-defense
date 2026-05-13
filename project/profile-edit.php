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

$isAdmin = ($user['role'] === 'admin');
$success = '';
$error = '';

// Обработка изменения имени
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_name'])) {
    $new_name = trim($_POST['name']);
    
    if (empty($new_name)) {
        $error = 'Имя не может быть пустым';
    } elseif (strlen($new_name) < 2) {
        $error = 'Имя должно содержать минимум 2 символа';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
        if ($stmt->execute([$new_name, $_SESSION['user_id']])) {
            $_SESSION['user_name'] = $new_name;
            $success = 'Имя успешно обновлено!';
            // Обновляем данные пользователя
            $user['name'] = $new_name;
        } else {
            $error = 'Ошибка при обновлении имени';
        }
    }
}

// Обработка изменения телефона
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_phone'])) {
    $new_phone = trim($_POST['phone']);
    
    $stmt = $pdo->prepare("UPDATE users SET phone = ? WHERE id = ?");
    if ($stmt->execute([$new_phone, $_SESSION['user_id']])) {
        $success = 'Телефон успешно обновлен!';
        $user['phone'] = $new_phone;
    } else {
        $error = 'Ошибка при обновлении телефона';
    }
}

// Обработка смены пароля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Пожалуйста, заполните все поля пароля';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Новые пароли не совпадают';
    } elseif (strlen($new_password) < 6) {
        $error = 'Новый пароль должен содержать минимум 6 символов';
    } else {
        // Проверяем текущий пароль
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user_data = $stmt->fetch();
        
        if (password_verify($current_password, $user_data['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed_password, $_SESSION['user_id']])) {
                $success = 'Пароль успешно изменен!';
            } else {
                $error = 'Ошибка при смене пароля';
            }
        } else {
            $error = 'Неверный текущий пароль';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки профиля - Щит Защиты</title>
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
        .settings-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .settings-header {
            background: linear-gradient(135deg, #1a2b3c, #2a4b6c);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .settings-header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .settings-header p {
            opacity: 0.9;
            font-size: 1rem;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }

        .settings-sidebar {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: fit-content;
        }

        .settings-avatar {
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

        .settings-name {
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #1a2b3c;
        }

        .settings-email {
            text-align: center;
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .settings-menu {
            list-style: none;
        }

        .settings-menu li {
            margin-bottom: 8px;
        }

        .settings-menu a {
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

        .settings-menu a:hover {
            background: #f0f4f8;
            transform: translateX(5px);
        }

        .settings-menu a.active {
            background: #1a2b3c;
            color: white;
        }

        .settings-menu i {
            width: 20px;
        }

        .settings-content {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .settings-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid #eee;
        }

        .settings-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .settings-section h3 {
            color: #1a2b3c;
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #e9c46a;
            box-shadow: 0 0 0 3px rgba(233, 196, 106, 0.1);
        }

        .form-group input:disabled {
            background: #f5f5f5;
            color: #999;
        }

        .btn-save {
            background: linear-gradient(135deg, #e9c46a, #f4a261);
            color: #1a2b3c;
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 196, 106, 0.3);
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #1a2b3c;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: #e9c46a;
        }

        @media (max-width: 768px) {
            .settings-grid {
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

    <div class="settings-container">
        <div class="settings-header">
            <h1><i class="fas fa-cog"></i> Настройки профиля</h1>
            <p>Управление личной информацией и безопасностью аккаунта</p>
        </div>
        
        <div class="settings-grid">
            <div class="settings-sidebar">
                <div class="settings-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    <?php if ($isAdmin): ?>
                        <div class="admin-crown">👑</div>
                    <?php endif; ?>
                </div>
                <div class="settings-name"><?php echo htmlspecialchars($user['name']); ?></div>
                <div class="settings-email"><?php echo htmlspecialchars($user['email']); ?></div>
                
                <ul class="settings-menu">
                    <li><a href="profile.php" class="active"><i class="fas fa-user"></i> Профиль</a></li>
                    <li><a href="profile.php?tab=orders"><i class="fas fa-history"></i> Мои заказы</a></li>
                    <li><a href="profile-edit.php" style="background: #f0f4f8;"><i class="fas fa-cog"></i> Настройки</a></li>
                </ul>
            </div>
            
            <div class="settings-content">
                <?php if ($success): ?>
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert-error">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Изменение имени -->
                <div class="settings-section">
                    <h3><i class="fas fa-user-edit"></i> Личная информация</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label for="name">Имя:</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                            <small style="color: #666; display: block; margin-top: 5px;">Email нельзя изменить</small>
                        </div>
                        <button type="submit" name="update_name" class="btn-save">
                            <i class="fas fa-save"></i> Сохранить имя
                        </button>
                    </form>
                </div>
                
                <!-- Изменение телефона -->
                <div class="settings-section">
                    <h3><i class="fas fa-phone-alt"></i> Контактный телефон</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label for="phone">Телефон:</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+7 (___) ___-__-__">
                            <small style="color: #666; display: block; margin-top: 5px;">Формат: +7 (999) 123-45-67</small>
                        </div>
                        <button type="submit" name="update_phone" class="btn-save">
                            <i class="fas fa-save"></i> Сохранить телефон
                        </button>
                    </form>
                </div>
                
                <!-- Смена пароля -->
                <div class="settings-section">
                    <h3><i class="fas fa-key"></i> Безопасность</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label for="current_password">Текущий пароль:</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">Новый пароль:</label>
                            <input type="password" id="new_password" name="new_password" required>
                            <small style="color: #666; display: block; margin-top: 5px;">Минимум 6 символов</small>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Подтверждение пароля:</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" name="change_password" class="btn-save">
                            <i class="fas fa-key"></i> Сменить пароль
                        </button>
                    </form>
                </div>
                
                <a href="profile.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Вернуться в профиль
                </a>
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