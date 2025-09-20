<?php
require_once 'config.php';
session_start();

error_log("Login attempt started");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    error_log("Username: $username");

    $sql = "SELECT id, password, role FROM users WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user) {
        error_log("User found in database");
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            error_log("Password verified successfully");
            echo json_encode(['success' => true]);
        } else {
            error_log("Password verification failed");
            echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        }
    } else {
        error_log("User not found in database");
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    }
}
?>