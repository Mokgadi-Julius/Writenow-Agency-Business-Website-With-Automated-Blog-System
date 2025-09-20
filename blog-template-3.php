<article class="blog-post template-3" data-post-id="<?php echo $blog['id']; ?>">
    <div class="post-grid">
        <div class="grid-item title-area">
            <h2 class="post-title"><?php echo htmlspecialchars($blog['title']); ?></h2>
            <div class="post-meta">
                <span class="post-date"><?php echo date('F j, Y', strtotime($blog['date_created'])); ?></span>
                <span class="post-author"><?php echo htmlspecialchars($blog['author']); ?></span>
            </div>
        </div>
        <div class="grid-item image-area">
            <div class="image-gallery">
                <img src="<?php echo htmlspecialchars($blog['image1']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="gallery-img">
                <img src="<?php echo htmlspecialchars($blog['image2']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="gallery-img">
            </div>
            <button class="gallery-nav prev"><i class="fas fa-chevron-left"></i></button>
            <button class="gallery-nav next"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="grid-item content-area">
            <div class="post-summary">
                <p><?php echo nl2br(htmlspecialchars($blog['summary'])); ?></p>
            </div>
            <div class="post-actions">
                <button class="read-more-btn">Explore Post</button>
                <div class="tags">
                    <?php
                    $tags = explode(',', $blog['tags']);
                    foreach ($tags as $tag) {
                        echo '<span class="tag">' . trim($tag) . '</span>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</article>