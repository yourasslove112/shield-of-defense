<?php
session_start();
require_once 'bd.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $service_type = $_POST['service_type'] ?? '';
    $service_name = $_POST['service_name'] ?? '';

    // Базовая защита от XSS
    $service_type = htmlspecialchars($service_type);
    $service_name = htmlspecialchars($service_name);

    $stmt = $pdo->prepare("INSERT INTO orders (user_id, service_type, service_name) VALUES (?, ?, ?)");
    if ($stmt->execute([$user_id, $service_type, $service_name])) {
        header("Location: profile.php?order_success=1");
    } else {
        echo "Ошибка при создании заказа.";
    }
}
?>