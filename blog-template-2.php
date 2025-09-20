<article class="blog-post template-2" data-post-id="<?php echo $blog['id']; ?>">
    <div class="post-image" style="background-image: url('<?php echo htmlspecialchars($blog['image1']); ?>');">
        <div class="image-overlay">
            <h2 class="post-title"><?php echo htmlspecialchars($blog['title']); ?></h2>
            <div class="post-meta">
                <span class="post-date"><?php echo date('F j, Y', strtotime($blog['date_created'])); ?></span>
                <span class="post-author"><?php echo htmlspecialchars($blog['author']); ?></span>
            </div>
        </div>
    </div>
    <div class="post-content">
        <div class="post-summary">
            <p><?php echo nl2br(htmlspecialchars($blog['summary'])); ?></p>
        </div>
        <div class="post-actions">
            <button class="read-more-btn">Read Full Article</button>
            <div class="engagement">
                <button class="like-btn" data-likes="0"><i class="far fa-heart"></i> <span class="like-count">0</span></button>
                <button class="comment-btn" data-comments="0"><i class="far fa-comment"></i> <span class="comment-count">0</span></button>
            </div>
        </div>
    </div>
</article>