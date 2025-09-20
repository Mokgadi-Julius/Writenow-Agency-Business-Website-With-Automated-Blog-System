<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Pagination settings
$items_per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Get total number of blogs
$total_stmt = $pdo->query("SELECT COUNT(*) FROM blogs");
$total_blogs = $total_stmt->fetchColumn();
$total_pages = ceil($total_blogs / $items_per_page);

// Get blogs with pagination
$stmt = $pdo->prepare("SELECT b.*, u.username as author FROM blogs b 
                     JOIN users u ON b.author_id = u.id 
                     ORDER BY b.date_created DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Blogs - WriteNow Agency</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet" type="text/css">
    <style>
        /* Add these styles for the blog management section */
        #blogsList {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-top: 20px;
        }

        #blogsList table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        #blogsList th {
            background-color: #b1160b;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 500;
        }

        #blogsList td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        #blogsList tr:hover {
            background-color: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            border: none;
            transition: background-color 0.3s ease;
        }

        .edit-btn {
            background-color: #2980b9;
            color: white;
            text-decoration: none;
        }

        .edit-btn:hover {
            background-color: #2473a6;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }

        .delete-btn:hover {
            background-color: #d44637;
        }

        /* Pagination styles */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            padding: 15px 0;
        }

        .pagination a {
            padding: 8px 16px;
            background: white;
            border: 1px solid #dee2e6;
            color: #b1160b;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background-color: #f8f9fa;
            border-color: #1a4f7c;
        }

        .pagination .active {
            background-color: #b1160b;
            color: white;
            border-color: #b1160b;
        }

        .pagination .disabled {
            color: #6c757d;
            pointer-events: none;
            background-color: #e9ecef;
        }

        /* Responsive styling */
        @media screen and (max-width: 768px) {
            #blogsList {
                overflow-x: auto;
            }
            
            .actions {
                flex-direction: column;
                gap: 5px;
            }

            .pagination {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Admin Dashboard - Blogs Management</h1>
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
                <form id="addBlogForm" enctype="multipart/form-data">
    <input type="text" id="blogTitle" name="title" placeholder="Blog Title" required>
    
    <!-- New SEO fields -->
    <textarea id="metaDescription" name="meta_description" 
              placeholder="Meta Description (max 160 characters)" maxlength="160"></textarea>
    <input type="text" id="metaKeywords" name="meta_keywords" 
           placeholder="Meta Keywords (comma separated)">
    
    <textarea id="blogContent" name="content" placeholder="Blog Content" required></textarea>
    <textarea id="blogSummary" name="summary" placeholder="Blog Summary" required></textarea>
    
    <!-- Enhanced template selection -->
    <select id="blogTemplate" name="template_id" required>
        <option value="1">Text Only</option>
        <option value="2">One Image</option>
        <option value="3">Gallery Style</option>
    </select>

    <!-- Tags field -->
    <input type="text" id="blogTags" name="tags" 
           placeholder="Tags (comma separated)">

    <!-- Status selection -->
    <select id="blogStatus" name="status">
        <option value="published">Published</option>
        <option value="draft">Draft</option>
    </select>

    <!-- Keep your existing image fields -->
    <input type="file" id="blogImage1" name="image1" accept="image/*">
    <input type="file" id="blogImage2" name="image2" accept="image/*">
    
    <button type="submit">Create Blog</button>
</form>

<form action="generate_blog_sitemap.php" method="POST">
    <button type="submit" class="btn btn-primary">Regenerate Sitemap</button>
</form>

                <h2>Manage Blogs</h2>
                <div id="blogsList">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($blogs as $blog): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($blog['title']); ?></td>
                                    <td><?php echo htmlspecialchars($blog['author']); ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($blog['date_created'])); ?></td>
                                    <td class="actions">
                                        <a href="edit_blog.php?id=<?php echo $blog['id']; ?>" class="edit-btn">Edit</a>
                                        <button class="delete-btn" data-id="<?php echo $blog['id']; ?>">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=1">&laquo; First</a>
                                <a href="?page=<?php echo $page-1; ?>">Previous</a>
                            <?php endif; ?>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($start + 4, $total_pages);
                            $start = max(1, $end - 4);

                            for ($i = $start; $i <= $end; $i++) {
                                if ($i == $page) {
                                    echo "<a href='#' class='active'>$i</a>";
                                } else {
                                    echo "<a href='?page=$i'>$i</a>";
                                }
                            }
                            ?>

                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page+1; ?>">Next</a>
                                <a href="?page=<?php echo $total_pages; ?>">Last &raquo;</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
    <script src="js/admin-common.js"></script>
    <script src="js/blog-admin.js"></script>
</body>
</html>