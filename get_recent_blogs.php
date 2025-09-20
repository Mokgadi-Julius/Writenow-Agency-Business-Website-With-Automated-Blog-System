<?php
require_once 'config.php';
header('Content-Type: application/json');

function getRecentBlogs($limit = 3) {
    global $pdo;
    
    // Modified query to handle GROUP BY properly
    $stmt = $pdo->prepare("
        SELECT DISTINCT 
            b.id,
            b.title,
            b.status,
            b.date_created,
            b.author_id,
            MAX(i.image_url) as image_url,
            GROUP_CONCAT(DISTINCT t.name) as tag_name,
            (SELECT username FROM users WHERE id = b.author_id) as author
        FROM blogs b
        INNER JOIN images i ON b.id = i.blog_id
        LEFT JOIN blog_tags bt ON b.id = bt.blog_id
        LEFT JOIN tags t ON bt.tag_id = t.id
        WHERE b.status = 'published'
        AND i.image_order = 1
        GROUP BY 
            b.id,
            b.title,
            b.status,
            b.date_created,
            b.author_id
        ORDER BY b.date_created DESC
        LIMIT ?
    ");
    
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

try {
    $blogs = getRecentBlogs(3);
    echo json_encode([
        'success' => true, 
        'blogs' => $blogs
    ]);
} catch (Exception $e) {
    error_log("Blog fetch error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error loading articles. Please try again later.'
    ]);
}
?>