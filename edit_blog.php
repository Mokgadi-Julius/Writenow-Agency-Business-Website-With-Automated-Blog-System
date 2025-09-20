<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$blog_id = $_GET['id'] ?? null;

if (!$blog_id) {
    header('Location: admin_blog.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $summary = $_POST['summary'];
    $template_id = $_POST['template_id'];

    $stmt = $pdo->prepare("UPDATE blogs SET title = ?, content = ?, summary = ?, template_id = ? WHERE id = ?");
    $stmt->execute([$title, $content, $summary, $template_id, $blog_id]);

    // Handle image updates here if needed

    header('Location: admin_blog.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$blog_id]);
$blog = $stmt->fetch();

if (!$blog) {
    header('Location: admin_blog.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog - WriteNow Agency</title>
    <link href="css/admin.css" rel="stylesheet" type="text/css">
</head>
<body>
    <header>
        <h1>Edit Blog</h1>
        <nav>
            <a href="admin_blog.php">Back to Blogs</a>
        </nav>
    </header>
    
    <main>
        <form action="edit_blog.php?id=<?php echo $blog_id; ?>" method="post" enctype="multipart/form-data">
            <input type="text" name="title" value="<?php echo htmlspecialchars($blog['title']); ?>" required>
            <textarea name="content" required><?php echo htmlspecialchars($blog['content']); ?></textarea>
            <textarea name="summary" required><?php echo htmlspecialchars($blog['summary']); ?></textarea>
            <select name="template_id" required>
                <option value="1" <?php echo $blog['template_id'] == 1 ? 'selected' : ''; ?>>Text Only</option>
                <option value="2" <?php echo $blog['template_id'] == 2 ? 'selected' : ''; ?>>One Image</option>
            </select>
            <!-- Add image upload fields if needed -->
            <button type="submit">Update Blog</button>
        </form>
    </main>
</body>
</html>