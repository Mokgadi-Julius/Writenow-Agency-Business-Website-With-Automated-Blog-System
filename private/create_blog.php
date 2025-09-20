<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $summary = $_POST['summary'];
    $template_id = $_POST['template_id'];
    $author_id = $_SESSION['user_id'];
    
    // New fields
    $meta_description = $_POST['meta_description'] ?? null;
    $meta_keywords = $_POST['meta_keywords'] ?? null;
    $status = $_POST['status'] ?? 'published';
    $tags = !empty($_POST['tags']) ? array_map('trim', explode(',', $_POST['tags'])) : [];
    
    // Generate slug
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title));

    try {
        $pdo->beginTransaction();

        // Insert blog post with new fields
        $stmt = $pdo->prepare("
            INSERT INTO blogs (
                title, content, summary, author_id, template_id, 
                meta_description, meta_keywords, slug, status, 
                date_created
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $title, $content, $summary, $author_id, $template_id,
            $meta_description, $meta_keywords, $slug, $status
        ]);
        $blog_id = $pdo->lastInsertId();

        // Handle tags
        foreach ($tags as $tag) {
            // Insert tag if it doesn't exist
            $stmt = $pdo->prepare("
                INSERT IGNORE INTO tags (name, slug) 
                VALUES (?, ?)
            ");
            $stmt->execute([$tag, strtolower(str_replace(' ', '-', $tag))]);
            
            // Get tag ID
            $stmt = $pdo->prepare("SELECT id FROM tags WHERE name = ?");
            $stmt->execute([$tag]);
            $tag_id = $stmt->fetchColumn();
            
            // Link tag to blog
            if ($tag_id) {
                $stmt = $pdo->prepare("
                    INSERT IGNORE INTO blog_tags (blog_id, tag_id) 
                    VALUES (?, ?)
                ");
                $stmt->execute([$blog_id, $tag_id]);
            }
        }

        // Your existing image upload code
        $images_uploaded = 0;
        $upload_dir = 'uploads/';
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        for ($i = 1; $i <= 2; $i++) {
            if (isset($_FILES["image$i"]) && $_FILES["image$i"]['error'] == 0) {
                $file_name = $_FILES["image$i"]['name'];
                $file_tmp = $_FILES["image$i"]['tmp_name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (in_array($file_ext, $allowed_types)) {
                    $new_file_name = uniqid('', true) . '.' . $file_ext;
                    if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                        $stmt = $pdo->prepare("
                            INSERT INTO images (blog_id, image_url, image_order) 
                            VALUES (?, ?, ?)
                        ");
                        $stmt->execute([$blog_id, $upload_dir . $new_file_name, $i]);
                        $images_uploaded++;
                    }
                }
            }
        }

        // Validate images based on template
        if (($template_id == 2 && $images_uploaded != 1) || 
            ($template_id == 3 && $images_uploaded != 2)) {
            throw new Exception("Incorrect number of images for the selected template.");
        }

        $pdo->commit();
        echo json_encode([
            'success' => true, 
            'message' => 'Blog post created successfully',
            'images_uploaded' => $images_uploaded
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode([
            'success' => false, 
            'message' => 'Error creating blog post: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>