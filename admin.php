<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Writenow Agency</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet" type="text/css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Admin Dashboard</h1>
            <nav>
                <a href="admin.php">Dashboard</a>
                <a href="admin_projects.php">Manage Projects</a>
                <a href="admin_blog.php">Manage Blogs</a>
                <!-- <a href="admin_users.php">Manage Users</a> -->
                <a href="#" id="logoutBtn">Logout</a>
            </nav>
        </div>
    </header>

    <main>
  

        <section id="blog-management">
            <div class="container">
                <h2>Create New Blog</h2>
                <form id="addBlogForm">
                    <input type="text" id="blogTitle" name="title" placeholder="Blog Title" required>
                    <textarea id="blogContent" name="content" placeholder="Blog Content" required></textarea>
                    <textarea id="blogSummary" name="summary" placeholder="Blog Summary" required></textarea>
                    <select id="blogTemplate" name="template_id" required>
                        <option value="1">Text Only</option>
                        <option value="2">One Image</option>
                      
                    </select>
                    <input type="file" id="blogImage1" name="image1" accept="image/*">
                    <input type="file" id="blogImage2" name="image2" accept="image/*">
                    <button type="submit">Create Blog</button>
                </form>

            </div>
        </section>


    </main>
    <script src="js/admin.js"></script>
    <script src="js/admin-common.js"></script>

    <script src="js/admin-common.js"></script>
    <script src="js/blog-admin.js"></script>
</body>
</html>