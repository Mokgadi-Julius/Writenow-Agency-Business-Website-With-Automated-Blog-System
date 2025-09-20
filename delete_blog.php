<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$blog_id = $_GET['id'] ?? null;

if (!$blog_id) {
    echo json_encode(['success' => false, 'message' => 'No blog ID provided']);
    exit();
}

try {
    $pdo->beginTransaction();

    // Delete associated images
    $stmt = $pdo->prepare("SELECT image_url FROM images WHERE blog_id = ?");
    $stmt->execute([$blog_id]);
    $images = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($images as $image_url) {
        if (file_exists($image_url)) {
            unlink($image_url);
        }
    }

    // Delete image records from the database
    $stmt = $pdo->prepare("DELETE FROM images WHERE blog_id = ?");
    $stmt->execute([$blog_id]);

    // Delete the blog post
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->execute([$blog_id]);

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Blog post deleted successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Error deleting blog post: ' . $e->getMessage()]);
}