<?php
require_once 'config.php';
include 'header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: blog.php');
    exit();
}

$blog_id = (int)$_GET['id'];

// Enhanced blog query with SEO fields
$stmt = $pdo->prepare("
    SELECT b.*, i.image_url, i.image_order, 
           COALESCE(b.meta_description, SUBSTRING(b.summary, 1, 160)) as meta_desc,
           COALESCE(b.meta_keywords, '') as meta_keywords,
           GROUP_CONCAT(t.name) as tags
    FROM blogs b 
    LEFT JOIN images i ON b.id = i.blog_id 
    LEFT JOIN blog_tags bt ON b.id = bt.blog_id
    LEFT JOIN tags t ON bt.tag_id = t.id
    WHERE b.id = ?
    GROUP BY b.id, i.id
    ORDER BY i.image_order
");
$stmt->execute([$blog_id]);
$blogData = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$blogData) {
    header('Location: blog.php');
    exit();
}

$blog = $blogData[0];
$images = array_column($blogData, 'image_url', 'image_order');
$tags = explode(',', $blog['tags'] ?? '');

// Update view count
$stmt = $pdo->prepare("UPDATE blogs SET view_count = view_count + 1 WHERE id = ?");
$stmt->execute([$blog_id]);

// Fetch comments
$stmt = $pdo->prepare("
    SELECT * FROM comments 
    WHERE blog_id = ? AND is_approved = 1 
    ORDER BY created_at DESC
");
$stmt->execute([$blog_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Improved related posts query with fallback
if (!empty($tags)) {
    // First try to find posts with matching tags
    $stmt = $pdo->prepare("
        SELECT DISTINCT b.*, i.image_url 
        FROM blogs b
        LEFT JOIN blog_tags bt ON b.id = bt.blog_id
        LEFT JOIN tags t ON bt.tag_id = t.id
        LEFT JOIN images i ON b.id = i.blog_id AND i.image_order = 1
        WHERE t.name IN (" . str_repeat('?,', count($tags) - 1) . "?)
        AND b.id != ?
        AND b.status = 'published'
        LIMIT 3
    ");
    $params = array_merge($tags, [$blog_id]);
    $stmt->execute($params);
    $relatedPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If no posts found with tags, fall back to template matching
    if (empty($relatedPosts)) {
        $stmt = $pdo->prepare("
            SELECT DISTINCT b.*, i.image_url 
            FROM blogs b
            LEFT JOIN images i ON b.id = i.blog_id AND i.image_order = 1
            WHERE b.template_id = ? 
            AND b.id != ?
            AND b.status = 'published'
            LIMIT 3
        ");
        $stmt->execute([$blog['template_id'], $blog_id]);
        $relatedPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} else {
    // If no tags, use template matching directly
    $stmt = $pdo->prepare("
        SELECT DISTINCT b.*, i.image_url 
        FROM blogs b
        LEFT JOIN images i ON b.id = i.blog_id AND i.image_order = 1
        WHERE b.template_id = ? 
        AND b.id != ?
        AND b.status = 'published'
        LIMIT 3
    ");
    $stmt->execute([$blog['template_id'], $blog_id]);
    $relatedPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// If still no related posts, get latest posts
if (empty($relatedPosts)) {
    $stmt = $pdo->prepare("
        SELECT DISTINCT b.*, i.image_url 
        FROM blogs b
        LEFT JOIN images i ON b.id = i.blog_id AND i.image_order = 1
        WHERE b.id != ?
        AND b.status = 'published'
        ORDER BY b.date_created DESC
        LIMIT 3
    ");
    $stmt->execute([$blog_id]);
    $relatedPosts = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Generate canonical URL
$canonical_url = "https://" . $_SERVER['HTTP_HOST'] . "/blog-single.php?id=" . $blog_id;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?></title>
    
    <!-- Third-party CSS -->
    <link rel="stylesheet" href="plugins/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="plugins/fontawesome/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/blog-styles.css">
    <link rel="stylesheet" href="css/blog-single.css">
</head>

<body>


<style>/* Add this to your existing style tag */

/* Image Gallery Styling */
.image-gallery {
    display: grid;
    grid-template-columns: 1fr;  /* Changed to single column for larger images */
    gap: 40px;
    margin: 60px auto;
    max-width: 1200px;
    padding: 0 20px;
}

.gallery-item {
    margin: 0;
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    background: #f8f9fa;
    width: 100%;
}

.gallery-item img {
    width: 100%;
    height: 500px;  /* Increased height to match featured image */
    object-fit: cover;
    transition: transform 0.5s ease;
    display: block;
}

.gallery-item:hover img {
    transform: scale(1.02);
}
/* Lightbox styling */
.lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90vh;
}

.lightbox-content img {
    max-width: 100%;
    max-height: 90vh;
    object-fit: contain;
}

.close-lightbox {
    position: absolute;
    top: -40px;
    right: 0;
    color: white;
    background: none;
    border: none;
    font-size: 30px;
    cursor: pointer;
}

/* Comment Button Styling */
.comment-form button[type="submit"] {
    background-color: #b1160b;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    width: auto;
    min-width: 150px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 20px;
}

.comment-form button[type="submit"]:hover {
    background-color: #8b1209;
    transform: translateY(-2px);
}

.comment-form button[type="submit"]:active {
    transform: translateY(0);
}

/* Media Queries */
@media (max-width: 992px) {
    .gallery-item img {
        height: 400px;
    }
}

@media (max-width: 768px) {
    .gallery-item img {
        height: 300px;
    }
    
    .image-gallery {
        gap: 30px;
        padding: 0 15px;
    }
}

@media (max-width: 480px) {
    .gallery-item img {
        height: 250px;
    }
    
    .image-gallery {
        gap: 20px;
        padding: 0 10px;
    }
}
    
    .comment-form button[type="submit"] {
        width: 100%;
        padding: 10px 20px;
    }
    
    .lightbox-content {
        width: 95%;
    }
}

@media (max-width: 480px) {
    .gallery-item img {
        height: 180px;
    }
    
    .comment-form button[type="submit"] {
        font-size: 14px;
        padding: 8px 16px;
    }
}

/* Additional hover effects for gallery images on devices that support hover */
@media (hover: hover) {
    .gallery-item::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.2);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .gallery-item:hover::after {
        opacity: 1;
    }
}
</style>
    <main class="blog-single">
        <!-- Progress Reading Bar -->
        <div class="progress-bar"></div>
        
        <div class="container">
            <article class="blog-post template-<?php echo $blog['template_id']; ?>">
                <!-- Hero Section -->
                <div class="blog-hero">
                    <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
                    
                    <div class="post-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span class="date"><?php echo date('F j, Y', strtotime($blog['date_created'])); ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            <span class="read-time"><?php echo ceil(str_word_count($blog['content']) / 200); ?> min read</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-eye"></i>
                            <span class="views"><?php echo number_format($blog['view_count']); ?> views</span>
                        </div>
                    </div>

                    <?php if (!empty($tags)): ?>
                    <div class="tags">
                        <?php foreach ($tags as $tag): ?>
                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Featured Image -->
                <?php if (!empty($images[1])): ?>
                    <div class="featured-image">
                        <img src="<?php echo htmlspecialchars($images[1]); ?>" 
                             alt="<?php echo htmlspecialchars($blog['title']); ?>"
                             loading="lazy">
                    </div>
                <?php endif; ?>

                <!-- Social Share Buttons -->
                <div class="social-share-sidebar">
                    <button class="share-btn twitter" data-share="twitter">
                        <i class="fab fa-twitter"></i>
                    </button>
                    <button class="share-btn facebook" data-share="facebook">
                        <i class="fab fa-facebook-f"></i>
                    </button>
                    <button class="share-btn linkedin" data-share="linkedin">
                        <i class="fab fa-linkedin-in"></i>
                    </button>
                    <button class="share-btn whatsapp" data-share="whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </button>
                    <button class="share-btn copy-link" data-share="copy">
                        <i class="fas fa-link"></i>
                    </button>
                </div>

                <!-- Blog Content -->
                <div class="blog-content">
                    <?php if (!empty($blog['summary'])): ?>
                        <div class="blog-summary">
                            <?php echo nl2br(htmlspecialchars($blog['summary'])); ?>
                        </div>
                    <?php endif; ?>

                    <div class="content-body">
                        <?php echo nl2br(htmlspecialchars($blog['content'])); ?>
                    </div>
                </div>
<!-- Additional Images Gallery -->
<?php if (count($images) > 1): ?>
<div class="image-gallery">
    <?php foreach ($images as $order => $url): 
        if ($order == 1) continue; // Skip featured image
    ?>
        <figure class="gallery-item" onclick="openLightbox(this)">
            <img src="<?php echo htmlspecialchars($url); ?>" 
                 alt="<?php echo htmlspecialchars($blog['title']) . ' - Image ' . $order; ?>"
                 loading="lazy">
        </figure>
    <?php endforeach; ?>
</div>
<?php endif; ?>

                <!-- Comments Section -->
                <section class="comments-section" id="comments">
                    <h2>Comments (<?php echo count($comments); ?>)</h2>
                    
                    <!-- Comment Form -->
                    <div class="comment-form-wrapper">
    <h3>Leave a Comment</h3>
    <div id="commentMessage" class="alert" style="display: none;" role="alert"></div>
    <form id="commentForm" class="comment-form">
        <input type="hidden" name="blog_id" value="<?php echo $blog_id; ?>">
        <div class="form-grid">
            <div class="form-group">
                <label for="commenter_name">Name *</label>
                <input type="text" 
                       id="commenter_name" 
                       name="commenter_name" 
                       required 
                       minlength="2"
                       aria-required="true">
            </div>
            <div class="form-group">
                <label for="commenter_email">Email (optional)</label>
                <input type="email" 
                       id="commenter_email" 
                       name="commenter_email">
            </div>
        </div>
        <div class="form-group">
            <label for="content">Comment *</label>
            <textarea id="content" 
                      name="content" 
                      required 
                      rows="4"
                      maxlength="1000"
                      aria-required="true"></textarea>
            <div class="character-count">0/1000</div>
        </div>
        <button type="submit">Post Comment</button>
    </form>
</div>

                    <!-- Comments List -->
                    <div class="comments-list">
                        <?php foreach ($comments as $comment): ?>
                            <div class="comment">
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-author">
                                            <?php echo htmlspecialchars($comment['commenter_name']); ?>
                                        </span>
                                        <span class="comment-date">
                                            <?php echo date('M j, Y', strtotime($comment['created_at'])); ?>
                                        </span>
                                    </div>
                                    <div class="comment-text">
                                        <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <style>
                    /* Related Posts Section */
/* Related Posts Section */
.related-posts {
    margin: 60px 0;
    padding: 40px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.related-posts h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #333;
    font-size: 28px;
    font-weight: 600;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.related-post {
    text-decoration: none;
    color: inherit;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.related-post:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

.related-post img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.related-content {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: #fff;
}

.related-content h3 {
    margin: 0 0 15px 0;
    font-size: 18px;
    color: #333;
    line-height: 1.4;
    font-weight: 600;
}

.related-date {
    display: inline-block;
    color: #666;
    font-size: 14px;
    margin-top: auto;
    padding: 8px 0;
    border-top: 1px solid #eee;
}

/* For posts without images */
.related-post:not(:has(img)) .related-content {
    min-height: 200px;
    border-radius: 12px;
}

@media (max-width: 992px) {
    .related-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .related-grid {
        grid-template-columns: 1fr;
    }
    
    .related-posts {
        padding: 20px;
    }

    .related-content h3 {
        font-size: 16px;
    }

    .related-post:not(:has(img)) .related-content {
        min-height: 150px;
    }
}
                </style>


<!-- Related Posts -->
<?php if (!empty($relatedPosts)): ?>
<section class="related-posts">
    <h2>Related Articles</h2>
    <div class="related-grid">
        <?php foreach ($relatedPosts as $related): ?>
            <a href="blog-single.php?id=<?php echo $related['id']; ?>" 
               class="related-post">
                <?php if (!empty($related['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($related['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($related['title']); ?>"
                         loading="lazy">
                <?php endif; ?>
                <div class="related-content">
                    <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                    <span class="related-date">
                        <i class="fas fa-calendar-alt"></i>
                        <?php echo date('F j, Y', strtotime($related['date_created'])); ?>
                    </span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

                <a href="blog.php" class="back-to-blogs">
                    <i class="fas fa-arrow-left"></i> Back to Articles
                </a>
            </article>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Progress bar
        window.addEventListener('scroll', function() {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.querySelector(".progress-bar").style.width = scrolled + "%";
        });

        // Social Share Functionality
        document.querySelectorAll('.share-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const url = window.location.href;
                const title = document.querySelector('h1').textContent;
                
                const shareData = {
                    'twitter': `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`,
                    'facebook': `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`,
                    'linkedin': `https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(url)}&title=${encodeURIComponent(title)}`,
                    'whatsapp': `https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`,
                    'copy': null
                };

                const platform = this.dataset.share;
                if (platform === 'copy') {
                    navigator.clipboard.writeText(url).then(() => {
                        const originalHTML = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-check"></i>';
                        setTimeout(() => {
                            this.innerHTML = originalHTML;
                        }, 2000);
                    });
                } else {
                    window.open(shareData[platform], '_blank');
                }
            });
        });

        // Add this to your existing script section
function openLightbox(element) {
    const img = element.querySelector('img');
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <div class="lightbox-content">
            <img src="${img.src}" alt="${img.alt}">
            <button class="close-lightbox">&times;</button>
        </div>
    `;
    document.body.appendChild(lightbox);

    // Prevent body scroll when lightbox is open
    document.body.style.overflow = 'hidden';

    // Close lightbox
    lightbox.addEventListener('click', function(e) {
        if (e.target.className === 'lightbox' || e.target.className === 'close-lightbox') {
            this.remove();
            document.body.style.overflow = '';
        }
    });

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            lightbox.remove();
            document.body.style.overflow = '';
        }
    });
}

        // Comment Form Handling
// Comment Form Handling - Updated version
if (document.getElementById('commentForm')) {  // Check if form exists
    const commentForm = document.getElementById('commentForm');
    const messageDiv = document.getElementById('commentMessage');
    
    // Remove any existing event listeners
    const newForm = commentForm.cloneNode(true);
    commentForm.parentNode.replaceChild(newForm, commentForm);
    
    newForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Disable submit button to prevent double submission
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton.disabled) return;  // If button is already disabled, return
        submitButton.disabled = true;
        
        try {
            const formData = new FormData(this);
            
            const response = await fetch('ajax/handle_comment.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            messageDiv.textContent = result.message;
            messageDiv.className = 'alert ' + (result.success ? 'alert-success' : 'alert-danger');
            messageDiv.style.display = 'block';

            if (result.success) {
                this.reset();
                // Reset character count if exists
                const characterCount = document.querySelector('.character-count');
                if (characterCount) {
                    characterCount.textContent = '0/1000';
                }
                
                setTimeout(() => {
                    messageDiv.style.display = 'none';
                }, 5000);
            }
        } catch (error) {
            console.error('Error:', error);
            messageDiv.textContent = 'An error occurred. Please try again.';
            messageDiv.className = 'alert alert-danger';
            messageDiv.style.display = 'block';
        } finally {
            // Re-enable submit button after 2 seconds
            setTimeout(() => {
                submitButton.disabled = false;
            }, 2000);
        }
    });
}

// Character count for comment textarea
const textarea = document.querySelector('textarea[name="content"]');
const characterCount = document.querySelector('.character-count');

if (textarea && characterCount) {
    textarea.addEventListener('input', function() {
        const remaining = this.value.length;
        characterCount.textContent = `${remaining}/1000`;
        if (remaining >= 900) {
            characterCount.style.color = '#c41e3a';
        } else {
            characterCount.style.color = '';
        }
    });
}

// Lazy loading for images
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img[loading="lazy"]');
    if ('loading' in HTMLImageElement.prototype) {
        images.forEach(img => {
            if (img.dataset.src) {
                img.src = img.dataset.src;
            }
        });
    } else {
        // Fallback for browsers that don't support lazy loading
        const script = document.createElement('script');
        script.src = 'js/lazysizes.min.js';
        document.body.appendChild(script);
    }
});

// Smooth scroll to comments
document.querySelectorAll('a[href="#comments"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// Image gallery lightbox (if needed)
document.querySelectorAll('.gallery-item img').forEach(image => {
    image.addEventListener('click', function() {
        const lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.innerHTML = `
            <div class="lightbox-content">
                <img src="${this.src}" alt="${this.alt}">
                <button class="close-lightbox">&times;</button>
            </div>
        `;
        document.body.appendChild(lightbox);

        lightbox.addEventListener('click', function(e) {
            if (e.target.className === 'lightbox' || e.target.className === 'close-lightbox') {
                this.remove();
            }
        });
    });
});
});
</script>

<!-- Add JS libraries before the closing body tag -->

<?php include 'footer.php'; ?>
</body>
</html>