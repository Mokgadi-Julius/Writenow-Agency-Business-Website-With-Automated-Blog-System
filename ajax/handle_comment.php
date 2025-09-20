<?php
require_once '../config.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $blog_id = (int)$_POST['blog_id'];
    $name = trim($_POST['commenter_name']);
    $email = isset($_POST['commenter_email']) ? trim($_POST['commenter_email']) : '';
    $content = trim($_POST['content']);

    // Basic validation
    if (empty($name) || empty($content)) {
        throw new Exception('Name and comment are required.');
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO comments (
                blog_id, 
                commenter_name, 
                commenter_email, 
                content, 
                is_approved,
                created_at
            ) VALUES (?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $blog_id,
            $name,
            $email,
            $content,
            0  // Set is_approved to 0 for moderation
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your comment! It will appear after review.'
        ]);

    } catch (PDOException $e) {
        // Check if it's our duplicate error
        if (strpos($e->getMessage(), 'Duplicate comment detected') !== false) {
            echo json_encode([
                'success' => false,
                'message' => 'This comment has already been submitted recently.'
            ]);
            exit;
        }
        // For other database errors
        throw new Exception('Error saving comment. Please try again later.');
    }

} catch (Exception $e) {
    error_log('Comment Error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}