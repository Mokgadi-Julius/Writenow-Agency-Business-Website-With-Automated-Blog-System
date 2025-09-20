<?php
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    
    if (!$email) {
        echo json_encode([
            'success' => false,
            'message' => 'Please enter a valid email address.'
        ]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO subscribers (email) 
            VALUES (?) 
            ON DUPLICATE KEY UPDATE 
            status = 'active', 
            date_subscribed = CURRENT_TIMESTAMP
        ");
        
        $stmt->execute([$email]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for subscribing to our newsletter!'
        ]);
        
    } catch (PDOException $e) {
        error_log("Newsletter subscription error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred. Please try again later.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}
?>